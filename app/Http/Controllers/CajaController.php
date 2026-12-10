<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CajaController extends Controller
{
    public function index(Request $request)
    {
        $esAdmin = $this->esAdmin($request);

        $cobros = DB::table('pagos_venta as p')
            ->join('ventas as v', 'v.id', '=', 'p.venta_id')
            ->whereIn('v.estado', ['CONFIRMADA', 'ANULADA'])
            ->select('v.sesion_caja_id')
            ->selectRaw('SUM(CASE WHEN p.metodo = ? THEN p.monto_aplicado ELSE 0 END) AS efectivo', ['EFECTIVO'])
            ->selectRaw('SUM(CASE WHEN p.metodo = ? THEN p.monto_aplicado ELSE 0 END) AS tarjeta', ['TARJETA'])
            ->selectRaw('SUM(CASE WHEN p.metodo = ? THEN p.monto_aplicado ELSE 0 END) AS transferencia', ['TRANSFERENCIA'])
            ->selectRaw('SUM(p.monto_aplicado) AS total')
            ->groupBy('v.sesion_caja_id');

        $sesiones = DB::table('sesiones_caja as s')
            ->leftJoinSub($cobros, 'cobros', 'cobros.sesion_caja_id', '=', 's.id')
            ->join('cajas as c', 'c.id', '=', 's.caja_id')
            ->join('users as u', 'u.id', '=', 's.usuario_id')
            ->select('s.*', 'c.nombre as caja', 'u.name as operador')
            ->addSelect('cobros.efectivo', 'cobros.tarjeta', 'cobros.transferencia', 'cobros.total as total_cobrado')
            ->selectSub(DB::table('movimientos_caja as m')
                ->selectRaw('COALESCE(SUM(m.importe_delta), 0)')
                ->whereColumn('m.sesion_caja_id', 's.id'), 'saldo_actual')
            ->selectSub(DB::table('gastos as g')->selectRaw('COALESCE(SUM(g.importe), 0)')
                ->whereColumn('g.sesion_caja_id', 's.id'), 'total_gastos')
            ->selectSub(DB::table('devoluciones as d')->selectRaw('COALESCE(SUM(d.total), 0)')
                ->whereColumn('d.sesion_caja_id', 's.id'), 'total_reembolsado')
            ->when(! $esAdmin, fn ($query) => $query->where('s.usuario_id', $request->user()->id))
            ->orderByRaw("CASE WHEN s.estado = 'ABIERTA' THEN 0 ELSE 1 END")
            ->orderByDesc('s.id')->paginate(15);

        $cajas = $esAdmin ? collect() : DB::table('cajas as c')->where('c.activo', true)
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('sesiones_caja as s')
                ->whereColumn('s.caja_abierta_key', 'c.id'))
            ->orderBy('c.nombre')->get();

        $tieneAbierta = ! $esAdmin && DB::table('sesiones_caja')
            ->where('usuario_abierto_key', $request->user()->id)->exists();

        return view('caja.index', compact('sesiones', 'cajas', 'esAdmin', 'tieneAbierta'));
    }

    public function abrir(Request $request, int $id)
    {
        $datos = $request->validate(['fondo' => $this->reglasImporte()], [
            'fondo.regex' => 'Ingresa un fondo válido, por ejemplo 100.00.',
            'fondo.required' => 'Ingresa el fondo inicial.',
        ]);

        try {
            DB::transaction(function () use ($request, $id, $datos) {
                $cuenta = DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first();
                $rol = $cuenta ? DB::table('roles')->where('id', $cuenta->role_id)->value('codigo') : null;
                abort_unless($cuenta && $cuenta->activo && $rol === 'CAJERO', 403);
                $caja = DB::table('cajas')->where('id', $id)->lockForUpdate()->first();
                abort_if($caja === null, 404);

                if (! $caja->activo) {
                    throw ValidationException::withMessages(['caja' => 'La caja está inactiva.']);
                }

                $ahora = now('UTC');
                $operador = $request->user()->id;
                $sesion = DB::table('sesiones_caja')->insertGetId([
                    'caja_id' => $id,
                    'usuario_id' => $operador,
                    'estado' => 'ABIERTA',
                    'apertura_at' => $ahora,
                    'fondo_inicial' => $datos['fondo'],
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
                DB::table('movimientos_caja')->insert([
                    'sesion_caja_id' => $sesion,
                    'usuario_id' => $operador,
                    'tipo' => 'APERTURA',
                    'importe_delta' => $datos['fondo'],
                    'fecha_at' => $ahora,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
                Auditoria::registrar($operador, 'APERTURA_CAJA', 'sesiones_caja', $sesion);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['caja' => 'La caja está ocupada o ya tienes una sesión abierta.']);
        }

        return redirect()->route('caja.index')->with('success', 'Caja abierta.');
    }

    public function cerrar(Request $request, int $id)
    {
        $datos = $request->validate([
            'declarado' => $this->reglasImporte(),
            'observacion' => ['nullable', 'string', 'max:250'],
        ], [
            'declarado.required' => 'Ingresa el efectivo contado.',
            'declarado.regex' => 'Ingresa un importe válido, por ejemplo 100.00.',
        ]);

        DB::transaction(function () use ($request, $id, $datos) {
            $sesion = DB::table('sesiones_caja')->where('id', $id)->lockForUpdate()->first();
            abort_if($sesion === null, 404);
            abort_unless($this->esAdmin($request) || (int) $sesion->usuario_id === (int) $request->user()->id, 403);

            if ($sesion->estado === 'CERRADA') {
                return;
            }

            // Los futuros cobros y egresos deben bloquear esta misma sesión antes de escribir.
            $esperado = DB::table('movimientos_caja')->where('sesion_caja_id', $id)->sum('importe_delta');
            $diferencia = $this->centimos($datos['declarado']) - $this->centimos((string) $esperado);
            $ahora = now('UTC');

            DB::table('sesiones_caja')->where('id', $id)->update([
                'estado' => 'CERRADA',
                'cierre_at' => $ahora,
                'efectivo_esperado' => $esperado,
                'efectivo_declarado' => $datos['declarado'],
                'diferencia' => $this->importe($diferencia),
                'observacion' => $datos['observacion'] ?? null,
                'updated_at' => $ahora,
            ]);
            Auditoria::registrar($request->user()->id, 'CIERRE_CAJA', 'sesiones_caja', $id);
        }, 3);

        return redirect()->route('caja.index')->with('success', 'Arqueo guardado. La sesión está cerrada.');
    }

    private function esAdmin(Request $request): bool
    {
        return $request->attributes->get('rol_codigo') === 'ADMINISTRADOR';
    }

    private function reglasImporte(): array
    {
        return ['required', 'string', 'regex:/^\d{1,10}(\.\d{1,2})?$/D'];
    }

    private function centimos(string $importe): int
    {
        [$entero, $fraccion] = array_pad(explode('.', ltrim($importe, '-'), 2), 2, '');
        $valor = (int) $entero * 100 + (int) str_pad($fraccion, 2, '0');

        return str_starts_with($importe, '-') ? -$valor : $valor;
    }

    private function importe(int $centimos): string
    {
        $valor = abs($centimos);

        return ($centimos < 0 ? '-' : '').intdiv($valor, 100).'.'.str_pad((string) ($valor % 100), 2, '0', STR_PAD_LEFT);
    }
}
