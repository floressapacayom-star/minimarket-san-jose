<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VentaService
{
    public function confirmar(int $usuarioId, array $datos): int
    {
        $lineas = collect($datos['lineas'])->keyBy('producto_id')->sortKeys();
        $recibido = $this->entero($datos['efectivo'] ?? '0', 2);
        $digitales = [];
        foreach (['tarjeta' => 'TARJETA', 'transferencia' => 'TRANSFERENCIA'] as $campo => $metodo) {
            $monto = $this->entero($datos[$campo] ?? '0', 2);
            if ($monto > 0) {
                $referencia = $datos['referencia_' . $campo] ?? null;
                $this->exigir($referencia !== null, "Ingresa la referencia de {$campo}.");
                $digitales[] = [$metodo, $monto, $referencia];
            }
        }
        $totalDigital = array_sum(array_column($digitales, 1));
        $clienteId = isset($datos['cliente_id']) ? (int) $datos['cliente_id'] : null;
        $contenido = [
            $recibido,
            $lineas->map(fn($fila) => [(int) $fila['cantidad'], $this->entero($fila['precio'], 2)])->all(),
        ];
        if ($digitales !== []) {
            $contenido[] = $digitales;
        }
        if ($clienteId !== null) {
            $contenido['cliente_id'] = $clienteId;
        }
        $autorizaciones = $lineas->map(fn($fila) => (int) ($fila['autorizacion_id'] ?? 0))->filter();
        if ($autorizaciones->isNotEmpty()) {
            $contenido['autorizaciones'] = $autorizaciones->all();
        }
        $huella = hash('sha256', json_encode($contenido, JSON_THROW_ON_ERROR));

        return DB::transaction(function () use ($usuarioId, $datos, $lineas, $recibido, $huella, $digitales, $totalDigital, $clienteId) {
            // La misma fila de usuario serializa los reintentos del cajero, incluso tras el cierre.
            DB::table('users')->where('id', $usuarioId)->lockForUpdate()->first();
            $previa = DB::table('ventas as v')->join('sesiones_caja as s', 's.id', '=', 'v.sesion_caja_id')
                ->where('v.idempotencia', $datos['solicitud'])->where('s.usuario_id', $usuarioId)
                ->select('v.id', 'v.huella_solicitud')->first();

            if ($previa) {
                $this->exigir($previa->huella_solicitud === $huella, 'La solicitud ya se usó con otros datos.');
                return $previa->id;
            }

            $sesion = DB::table('sesiones_caja')->where('usuario_abierto_key', $usuarioId)->lockForUpdate()->first();
            $this->exigir($sesion !== null, 'Abre una caja antes de vender.');

            $cliente = $clienteId === null ? null : DB::table('clientes')
                ->where('id', $clienteId)->where('activo', true)->lockForUpdate()->first();
            $this->exigir($clienteId === null || $cliente !== null, 'El cliente ya no está disponible.');

            $productos = DB::table('productos')->whereIn('id', $lineas->keys())
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $hoy = now('America/Lima')->toDateString();
            $total = 0;
            $subtotal = 0;
            $preparadas = [];

            foreach ($lineas as $productoId => $fila) {
                $producto = $productos->get($productoId);
                $this->exigir($producto && $producto->activo, 'Un producto ya no está disponible.');
                $precio = $this->entero($producto->precio_venta, 2);
                $this->exigir($precio === $this->entero($fila['precio'], 2), "Cambió el precio de {$producto->nombre}. Recarga el POS y revisa el total.");

                $cantidad = (int) $fila['cantidad'];
                $bruto = $precio * $cantidad;
                $this->exigir($bruto <= 999999999999, 'El importe de la línea supera el máximo permitido.');
                $descuento = 0;
                $autorizacion = null;
                if (!empty($fila['autorizacion_id'])) {
                    $autorizacion = DB::table('autorizaciones_descuento')->where('id', $fila['autorizacion_id'])
                        ->where('cajero_id', $usuarioId)->where('producto_id', $productoId)
                        ->whereNull('detalle_venta_id')->where('expira_at', '>', now('UTC'))->lockForUpdate()->first();
                    $this->exigir($autorizacion !== null, 'El descuento está vencido, ya se usó o corresponde a otro producto.');
                    $descuento = $this->entero($autorizacion->importe, 2);
                    $this->exigir($descuento <= $bruto, 'El descuento supera el importe de la línea.');
                }
                $faltan = $cantidad;
                $asignaciones = [];
                $costoTotal = 0;
                $lotes = DB::table('lotes')->where('producto_id', $productoId)
                    ->where('cantidad_disponible', '>', 0)
                    ->where(function ($consulta) use ($hoy, $producto) {
                        $consulta->whereDate('vencimiento', '>=', $hoy);
                        if (!$producto->control_vencimiento) {
                            $consulta->orWhereNull('vencimiento');
                        }
                    })
                    ->orderBy('id')->lockForUpdate()->get()
                    ->sortBy(fn($lote) => [$lote->vencimiento ?? '9999-12-31', $lote->id]);

                foreach ($lotes as $lote) {
                    $tomar = min($faltan, $lote->cantidad_disponible);
                    $asignaciones[] = [$lote, $tomar];
                    $costoTotal += $tomar * $this->entero($lote->costo_unitario, 4);
                    $faltan -= $tomar;
                    if ($faltan === 0) {
                        break;
                    }
                }

                $this->exigir($faltan === 0, "Stock insuficiente para {$producto->nombre}.");
                $this->exigir($costoTotal <= 99999999999999, 'El costo excede el máximo permitido por línea.');
                $subtotal += $bruto;
                $total += $bruto - $descuento;
                $preparadas[] = [$producto, $cantidad, $precio, $costoTotal, $asignaciones, $descuento, $autorizacion];
            }

            $this->exigir($total >= 0 && $subtotal <= 999999999999, 'El total excede el rango permitido.');
            $this->exigir($totalDigital <= $total, 'Tarjeta y transferencia superan el total de la venta.');
            $efectivoAplicado = $total - $totalDigital;
            $this->exigir($recibido >= $efectivoAplicado, 'El efectivo recibido no cubre el saldo pendiente.');
            $this->exigir($efectivoAplicado > 0 || $recibido === 0, 'La venta ya está cubierta por medios digitales. Deja el efectivo en cero.');
            $saldo = DB::table('movimientos_caja')->where('sesion_caja_id', $sesion->id)->sum('importe_delta');
            $this->exigir($this->entero((string) $saldo, 2) + $efectivoAplicado <= 999999999999, 'La caja alcanzaría su importe máximo.');

            $ahora = now('UTC');
            $marcas = ['created_at' => $ahora, 'updated_at' => $ahora];
            $ventaId = DB::table('ventas')->insertGetId($marcas + [
                'sesion_caja_id' => $sesion->id,
                'cliente_id' => $cliente?->id,
                'cliente_nombre' => $cliente?->nombre,
                'folio' => 'V-' . Str::upper(Str::random(24)),
                'fecha_at' => $ahora,
                'subtotal' => $this->decimal($subtotal, 2),
                'descuento_total' => $this->decimal($subtotal - $total, 2),
                'total' => $this->decimal($total, 2),
                'idempotencia' => $datos['solicitud'],
                'huella_solicitud' => $huella,
            ]);

            foreach ($preparadas as [$producto, $cantidad, $precio, $costo, $asignaciones, $descuento, $autorizacion]) {
                $neto = $precio * $cantidad - $descuento;
                $asignadas = 0;
                $detalleId = DB::table('detalle_ventas')->insertGetId($marcas + [
                    'venta_id' => $ventaId,
                    'producto_id' => $producto->id,
                    'sku_historico' => $producto->sku,
                    'nombre_historico' => $producto->nombre,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $this->decimal($precio, 2),
                    'importe' => $this->decimal($neto, 2),
                    'descuento' => $this->decimal($descuento, 2),
                    'costo_total' => $this->decimal($costo, 4),
                ]);

                if ($autorizacion) {
                    DB::table('autorizaciones_descuento')->where('id', $autorizacion->id)
                        ->update(['detalle_venta_id' => $detalleId, 'updated_at' => $ahora]);
                }

                foreach ($asignaciones as [$lote, $tomar]) {
                    $importeLote = intdiv($neto * ($asignadas + $tomar), $cantidad)
                        - intdiv($neto * $asignadas, $cantidad);
                    $asignadas += $tomar;
                    $saldoLote = $lote->cantidad_disponible - $tomar;
                    $asignacionId = DB::table('asignaciones_venta_lote')->insertGetId($marcas + [
                        'detalle_venta_id' => $detalleId,
                        'lote_id' => $lote->id,
                        'cantidad' => $tomar,
                        'costo_unitario' => $lote->costo_unitario,
                        'importe_asignado' => $this->decimal($importeLote, 2),
                    ]);
                    DB::table('lotes')->where('id', $lote->id)->update([
                        'cantidad_disponible' => $saldoLote,
                        'updated_at' => $ahora,
                    ]);
                    DB::table('movimientos_inventario')->insert($marcas + [
                        'lote_id' => $lote->id,
                        'usuario_id' => $usuarioId,
                        'asignacion_venta_lote_id' => $asignacionId,
                        'fecha_at' => $ahora,
                        'tipo' => 'VENTA',
                        'cantidad_delta' => -$tomar,
                        'saldo_posterior' => $saldoLote,
                        'costo_unitario' => $lote->costo_unitario,
                    ]);
                }
            }

            foreach ($digitales as [$metodo, $monto, $referencia]) {
                DB::table('pagos_venta')->insert($marcas + [
                    'venta_id' => $ventaId,
                    'metodo' => $metodo,
                    'monto_aplicado' => $this->decimal($monto, 2),
                    'monto_recibido' => $this->decimal($monto, 2),
                    'vuelto' => '0.00',
                    'referencia' => $referencia,
                ]);
            }

            if ($efectivoAplicado > 0) {
                $pagoId = DB::table('pagos_venta')->insertGetId($marcas + [
                    'venta_id' => $ventaId,
                    'metodo' => 'EFECTIVO',
                    'monto_aplicado' => $this->decimal($efectivoAplicado, 2),
                    'monto_recibido' => $this->decimal($recibido, 2),
                    'vuelto' => $this->decimal($recibido - $efectivoAplicado, 2),
                ]);
                DB::table('movimientos_caja')->insert($marcas + [
                    'sesion_caja_id' => $sesion->id,
                    'usuario_id' => $usuarioId,
                    'pago_venta_id' => $pagoId,
                    'fecha_at' => $ahora,
                    'tipo' => 'COBRO',
                    'importe_delta' => $this->decimal($efectivoAplicado, 2),
                ]);
            }

            Auditoria::registrar($usuarioId, 'VENTA_CONFIRMADA', 'ventas', $ventaId);
            return $ventaId;
        }, 3);
    }

    private function exigir(bool $condicion, string $mensaje): void
    {
        if (!$condicion) {
            throw ValidationException::withMessages(['venta' => $mensaje]);
        }
    }

    private function entero(string $valor, int $escala): int
    {
        [$entero, $fraccion] = array_pad(explode('.', $valor, 2), 2, '');
        return (int) $entero * (10 ** $escala) + (int) str_pad($fraccion, $escala, '0');
    }

    private function decimal(int $valor, int $escala): string
    {
        $base = 10 ** $escala;
        return intdiv($valor, $base) . '.' . str_pad((string) ($valor % $base), $escala, '0', STR_PAD_LEFT);
    }
}
