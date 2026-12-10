<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DevolucionController extends Controller
{
    public function index(int $id)
    {
        $venta = DB::table('ventas')->find($id);
        abort_if(!$venta, 404);
        $lineas = $this->lineas($id);
        $cajas = DB::table('sesiones_caja as s')->join('cajas as c', 'c.id', '=', 's.caja_id')
            ->where('s.estado', 'ABIERTA')->select('s.id', 'c.nombre')->orderBy('s.id')->get();
        $historial = DB::table('devoluciones')->where('venta_id', $id)->latest('id')->paginate(15);
        $solicitud = (string) Str::uuid();

        return view('ventas.devolucion', compact('venta', 'lineas', 'cajas', 'historial', 'solicitud'));
    }

    public function guardar(Request $request, int $id)
    {
        $datos = $request->validate([
            'solicitud' => ['required', 'uuid'],
            'caja' => ['required', 'integer', 'min:1'],
            'motivo' => ['required', 'string', 'max:250'],
            'efectivo_aceptado' => ['accepted'],
            'anular' => ['sometimes', 'accepted'],
            'lineas' => ['required', 'array', 'max:1000'],
            'lineas.*.cantidad' => ['required', 'integer', 'min:0', 'max:100000'],
            'lineas.*.destino' => ['required', 'in:REINTEGRAR,MERMA'],
        ]);
        $seleccion = array_filter($datos['lineas'], fn ($fila) => (int) $fila['cantidad'] > 0);
        ksort($seleccion);
        $anular = isset($datos['anular']);
        $contenido = [$id, (int) $datos['caja'], $datos['motivo'], $seleccion];
        if ($anular) {
            $contenido[] = 'ANULACION';
        }
        $huella = hash('sha256', json_encode($contenido, JSON_THROW_ON_ERROR));
        $usuario = $request->user()->id;

        try {
            DB::transaction(function () use ($id, $datos, $seleccion, $huella, $usuario, $anular) {
                $venta = DB::table('ventas')->where('id', $id)->lockForUpdate()->first();
                abort_if(!$venta, 404);
                $caja = DB::table('sesiones_caja')->where('id', $datos['caja'])->lockForUpdate()->first();

                $previa = DB::table('devoluciones')->where('idempotencia', $datos['solicitud'])->first();
                if ($previa) {
                    abort_unless($previa->huella_solicitud === $huella && (int) $previa->usuario_id === (int) $usuario, 409);
                    return;
                }

                $this->exigir($venta->estado === 'CONFIRMADA' && $seleccion !== [], 'Selecciona unidades de una venta confirmada.');
                $this->exigir($caja && $caja->estado === 'ABIERTA', 'Selecciona una caja abierta.');
                $lineas = $this->lineas($id)->keyBy('id');
                if ($anular) {
                    $this->exigir(
                        !DB::table('devoluciones')->where('venta_id', $id)->exists()
                            && count($seleccion) === $lineas->count()
                            && $lineas->every(fn ($linea) => (int) ($seleccion[$linea->id]['cantidad'] ?? 0) === (int) $linea->cantidad),
                        'Para anular, selecciona todas las unidades de una venta sin devoluciones previas.'
                    );
                }

                $idsLote = [];
                $total = 0;
                $detalles = [];

                foreach ($seleccion as $asignacion => $fila) {
                    $linea = $lineas->get($asignacion);
                    $cantidad = (int) $fila['cantidad'];
                    $this->exigir($linea && $cantidad <= $linea->cantidad - $linea->devueltas, 'La cantidad supera las unidades pendientes de devolución.');
                    $neto = $this->entero($linea->importe_asignado, 2);
                    $importe = intdiv($neto * ($linea->devueltas + $cantidad), $linea->cantidad)
                        - intdiv($neto * $linea->devueltas, $linea->cantidad);
                    $total += $importe;
                    $detalles[] = [$linea, $cantidad, $fila['destino'], $importe];
                    $idsLote[] = $linea->lote_id;
                }

                if ($anular) {
                    $this->exigir($total === $this->entero($venta->total, 2), 'El reembolso no coincide con el total original.');
                }

                $saldo = DB::table('movimientos_caja')->where('sesion_caja_id', $caja->id)->sum('importe_delta');
                $this->exigir($this->entero((string) $saldo, 2) >= $total, 'La caja no tiene efectivo suficiente.');
                $lotes = DB::table('lotes')->whereIn('id', $idsLote)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $ahora = now('UTC');
                $hoy = now('America/Lima')->toDateString();
                $fechas = ['created_at' => $ahora, 'updated_at' => $ahora];

                $devolucion = DB::table('devoluciones')->insertGetId($fechas + [
                    'venta_id' => $id,
                    'tipo' => $anular ? 'ANULACION' : 'DEVOLUCION',
                    'sesion_caja_id' => $caja->id,
                    'usuario_id' => $usuario,
                    'fecha_at' => $ahora,
                    'motivo' => $datos['motivo'],
                    'total' => $this->decimal($total, 2),
                    'aceptacion_efectivo' => true,
                    'idempotencia' => $datos['solicitud'],
                    'huella_solicitud' => $huella,
                ]);

                foreach ($detalles as [$linea, $cantidad, $destino, $importe]) {
                    $lote = $lotes[$linea->lote_id];
                    $detalle = DB::table('detalle_devoluciones')->insertGetId($fechas + [
                        'devolucion_id' => $devolucion,
                        'asignacion_venta_lote_id' => $linea->id,
                        'cantidad' => $cantidad,
                        'destino' => $destino,
                        'importe' => $this->decimal($importe, 2),
                        'costo' => $this->decimal($this->entero($linea->costo_unitario, 4) * $cantidad, 4),
                    ]);

                    if ($destino === 'REINTEGRAR') {
                        $this->exigir(!$lote->vencimiento || $lote->vencimiento >= $hoy, 'Un lote vencido debe registrarse como merma.');
                        $lote->cantidad_disponible += $cantidad;
                        $this->exigir($lote->cantidad_disponible <= 4294967295, 'El saldo supera el máximo permitido.');
                        DB::table('lotes')->where('id', $lote->id)->update([
                            'cantidad_disponible' => $lote->cantidad_disponible, 'updated_at' => $ahora,
                        ]);
                        DB::table('movimientos_inventario')->insert($fechas + [
                            'lote_id' => $lote->id,
                            'usuario_id' => $usuario,
                            'fecha_at' => $ahora,
                            'tipo' => 'DEVOLUCION',
                            'cantidad_delta' => $cantidad,
                            'saldo_posterior' => $lote->cantidad_disponible,
                            'costo_unitario' => $linea->costo_unitario,
                            'detalle_devolucion_id' => $detalle,
                        ]);
                    }
                }

                if ($total > 0) {
                    DB::table('movimientos_caja')->insert($fechas + [
                        'sesion_caja_id' => $caja->id,
                        'usuario_id' => $usuario,
                        'fecha_at' => $ahora,
                        'tipo' => 'REEMBOLSO',
                        'importe_delta' => '-'.$this->decimal($total, 2),
                        'devolucion_id' => $devolucion,
                    ]);
                }
                if ($anular) {
                    DB::table('ventas')->where('id', $id)->update([
                        'estado' => 'ANULADA',
                        'updated_at' => $ahora,
                    ]);
                }
                Auditoria::registrar($usuario, $anular ? 'VENTA_ANULADA' : 'DEVOLUCION', 'devoluciones', $devolucion);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            abort(409, 'La solicitud ya se utilizó. Revisa el historial de devoluciones.');
        }

        return redirect()->route('ventas.devolucion', $id)->with('success', $anular ? 'Venta anulada y reembolso registrado.' : 'Devolución registrada.');
    }

    private function lineas(int $venta)
    {
        return DB::table('asignaciones_venta_lote as a')
            ->join('detalle_ventas as d', 'd.id', '=', 'a.detalle_venta_id')
            ->join('lotes as l', 'l.id', '=', 'a.lote_id')
            ->where('d.venta_id', $venta)->select('a.*', 'd.nombre_historico', 'l.codigo')
            ->selectSub(DB::table('detalle_devoluciones as dd')->selectRaw('COALESCE(SUM(dd.cantidad), 0)')
                ->whereColumn('dd.asignacion_venta_lote_id', 'a.id'), 'devueltas')
            ->orderBy('a.id')->get();
    }

    private function exigir(bool $condicion, string $mensaje): void
    {
        if (!$condicion) {
            throw ValidationException::withMessages(['devolucion' => $mensaje]);
        }
    }

    private function entero(string $valor, int $escala): int
    {
        [$entero, $fraccion] = array_pad(explode('.', ltrim($valor, '-'), 2), 2, '');
        $total = (int) $entero * (10 ** $escala) + (int) str_pad($fraccion, $escala, '0');
        return str_starts_with($valor, '-') ? -$total : $total;
    }

    private function decimal(int $valor, int $escala): string
    {
        $base = 10 ** $escala;
        return intdiv($valor, $base).'.'.str_pad((string) ($valor % $base), $escala, '0', STR_PAD_LEFT);
    }
}
