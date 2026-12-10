<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InventarioInicial
{
    public function registrar(int $usuario, array $datos): int
    {
        return DB::transaction(function () use ($usuario, $datos) {
            $producto = DB::table('productos')->where('id', $datos['producto_id'])->lockForUpdate()->first();
            if (!$producto || !$producto->activo || ($producto->control_vencimiento && empty($datos['vencimiento']))) {
                throw ValidationException::withMessages(['producto_id' => 'El producto debe estar activo y llevar fecha si controla vencimiento.']);
            }

            if (DB::table('lotes')->where('producto_id', $producto->id)->where('codigo', $datos['codigo'])->exists()) {
                throw ValidationException::withMessages(['codigo' => 'Ese lote ya existe. Usa su Kardex para corregir el saldo.']);
            }

            $ahora = now('UTC');
            $fechas = ['created_at' => $ahora, 'updated_at' => $ahora];
            $lote = DB::table('lotes')->insertGetId($fechas + [
                'producto_id' => $producto->id,
                'codigo' => $datos['codigo'],
                'vencimiento' => $datos['vencimiento'] ?? null,
                'ingreso_at' => $ahora,
                'costo_unitario' => $datos['costo'],
                'cantidad_disponible' => $datos['cantidad'],
            ]);
            $ajuste = DB::table('ajustes_inventario')->insertGetId($fechas + [
                'usuario_id' => $usuario,
                'fecha_at' => $ahora,
                'motivo' => $datos['motivo'],
                'tipo' => 'INICIAL',
                'idempotencia' => (string) Str::uuid(),
            ]);
            $detalle = DB::table('detalle_ajustes')->insertGetId($fechas + [
                'ajuste_id' => $ajuste,
                'lote_id' => $lote,
                'cantidad_delta' => $datos['cantidad'],
                'costo_unitario' => $datos['costo'],
            ]);
            DB::table('movimientos_inventario')->insert($fechas + [
                'lote_id' => $lote,
                'usuario_id' => $usuario,
                'fecha_at' => $ahora,
                'tipo' => 'AJUSTE',
                'cantidad_delta' => $datos['cantidad'],
                'saldo_posterior' => $datos['cantidad'],
                'costo_unitario' => $datos['costo'],
                'detalle_ajuste_id' => $detalle,
            ]);
            Auditoria::registrar($usuario, 'INVENTARIO_INICIAL', 'ajustes_inventario', $ajuste);
            return $lote;
        }, 3);
    }
}
