<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class GastoCajaController extends Controller
{
    public function index(int $id)
    {
        $sesion = DB::table('sesiones_caja as s')->join('cajas as c', 'c.id', '=', 's.caja_id')
            ->select('s.id', 's.estado', 'c.nombre as caja')->where('s.id', $id)->first();
        abort_if($sesion === null, 404);

        $gastos = DB::table('gastos as g')->join('users as u', 'u.id', '=', 'g.usuario_id')
            ->where('g.sesion_caja_id', $id)->select('g.*', 'u.name as operador')
            ->orderByDesc('g.id')->paginate(20);
        $solicitud = (string) Str::uuid();

        return view('caja.gastos', compact('sesion', 'gastos', 'solicitud'));
    }

    public function guardar(Request $request, int $id)
    {
        $datos = $request->validate([
            'concepto' => ['required', 'string', 'max:200'],
            'importe' => ['required', 'string', 'regex:/^\d{1,10}(\.\d{1,2})?$/D', 'numeric', 'min:0.01'],
            'solicitud' => ['required', 'uuid'],
        ], [
            'concepto.required' => 'Indica el motivo del gasto.',
            'importe.min' => 'El gasto debe ser de al menos S/ 0.01.',
            'importe.regex' => 'Escribe un importe con hasta dos decimales.',
        ]);

        $usuario = $request->user()->id;

        try {
            DB::transaction(function () use ($id, $usuario, $datos) {
                $sesion = DB::table('sesiones_caja')->where('id', $id)->lockForUpdate()->first();
                abort_if($sesion === null, 404);

                $previo = DB::table('gastos')->where('idempotencia', $datos['solicitud'])->first();
                if ($previo !== null) {
                    abort_unless(
                        (int) $previo->sesion_caja_id === $id
                        && (int) $previo->usuario_id === (int) $usuario
                        && $previo->concepto === $datos['concepto']
                        && $this->centimos($previo->importe) === $this->centimos($datos['importe']),
                        409,
                        'Esta solicitud ya se utilizó para otro gasto.'
                    );
                    return;
                }

                if ($sesion->estado !== 'ABIERTA') {
                    throw ValidationException::withMessages(['importe' => 'La sesión está cerrada.']);
                }

                $saldo = DB::table('movimientos_caja')->where('sesion_caja_id', $id)->sum('importe_delta');
                if ($this->centimos((string) $saldo) < $this->centimos($datos['importe'])) {
                    throw ValidationException::withMessages(['importe' => 'El gasto supera el efectivo disponible en esta caja.']);
                }

                $ahora = now('UTC');
                $comunes = [
                    'sesion_caja_id' => $id,
                    'usuario_id' => $usuario,
                    'fecha_at' => $ahora,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
                $gasto = DB::table('gastos')->insertGetId($comunes + [
                    'concepto' => $datos['concepto'],
                    'importe' => $datos['importe'],
                    'idempotencia' => $datos['solicitud'],
                ]);
                DB::table('movimientos_caja')->insert($comunes + [
                    'gasto_id' => $gasto,
                    'tipo' => 'GASTO',
                    'importe_delta' => '-'.$datos['importe'],
                ]);
                Auditoria::registrar($usuario, 'GASTO_CAJA', 'gastos', $gasto);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            abort(409, 'Esta solicitud ya se utilizó. Revisa el registro de gastos.');
        }

        return redirect()->route('caja.gastos', $id)->with('success', 'Gasto registrado.');
    }

    private function centimos(string $importe): int
    {
        [$entero, $decimal] = array_pad(explode('.', ltrim($importe, '-'), 2), 2, '');
        $valor = (int) $entero * 100 + (int) str_pad($decimal, 2, '0');

        return str_starts_with($importe, '-') ? -$valor : $valor;
    }
}
