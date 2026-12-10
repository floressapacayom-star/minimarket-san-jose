<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AjusteInventarioController extends Controller
{
    public function guardar(Request $request, int $id)
    {
        $datos = $request->validate([
            'solicitud' => ['required', 'uuid'],
            'tipo' => ['required', 'in:CONTEO,MERMA'],
            'cantidad' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'saldo_visto' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'ultimo_movimiento' => ['required', 'integer', 'min:0'],
            'motivo' => ['required', 'string', 'max:250'],
        ]);

        $usuario = $request->user()->id;
        $saldoVisto = (int) $datos['saldo_visto'];
        $cantidad = (int) $datos['cantidad'];
        $delta = $datos['tipo'] === 'MERMA' ? -$cantidad : $cantidad - $saldoVisto;

        try {
            DB::transaction(function () use ($id, $usuario, $datos, $saldoVisto, $delta) {
                $lote = DB::table('lotes')->where('id', $id)->lockForUpdate()->first();
                abort_if($lote === null, 404);

                $previo = DB::table('ajustes_inventario as a')
                    ->join('detalle_ajustes as d', 'd.ajuste_id', '=', 'a.id')
                    ->where('a.idempotencia', $datos['solicitud'])
                    ->select('a.usuario_id', 'a.tipo', 'a.motivo', 'd.lote_id', 'd.cantidad_delta')
                    ->first();
                if ($previo !== null) {
                    abort_unless(
                        (int) $previo->usuario_id === (int) $usuario
                        && (int) $previo->lote_id === $id
                        && (int) $previo->cantidad_delta === $delta
                        && $previo->tipo === $datos['tipo']
                        && $previo->motivo === $datos['motivo'],
                        409,
                        'La solicitud ya corresponde a otro ajuste.'
                    );
                    return;
                }

                $saldo = (int) $lote->cantidad_disponible;
                $ultimoMovimiento = (int) DB::table('movimientos_inventario')->where('lote_id', $id)->max('id');
                if ($saldo !== $saldoVisto || $ultimoMovimiento !== (int) $datos['ultimo_movimiento']) {
                    throw ValidationException::withMessages(['cantidad' => 'El lote cambió desde que abriste la página. Revisa el saldo y vuelve a confirmar.']);
                }
                if ($delta === 0 || $delta < -2147483648 || $delta > 2147483647 || $saldo + $delta < 0) {
                    throw ValidationException::withMessages(['cantidad' => 'El ajuste debe cambiar el saldo y quedar dentro de los límites permitidos.']);
                }

                $ahora = now('UTC');
                $fechas = ['created_at' => $ahora, 'updated_at' => $ahora];
                $ajuste = DB::table('ajustes_inventario')->insertGetId($fechas + [
                    'usuario_id' => $usuario,
                    'fecha_at' => $ahora,
                    'motivo' => $datos['motivo'],
                    'tipo' => $datos['tipo'],
                    'idempotencia' => $datos['solicitud'],
                ]);
                $detalle = DB::table('detalle_ajustes')->insertGetId($fechas + [
                    'ajuste_id' => $ajuste,
                    'lote_id' => $id,
                    'cantidad_delta' => $delta,
                    'costo_unitario' => $lote->costo_unitario,
                ]);
                DB::table('lotes')->where('id', $id)->update([
                    'cantidad_disponible' => $saldo + $delta,
                    'updated_at' => $ahora,
                ]);
                DB::table('movimientos_inventario')->insert($fechas + [
                    'lote_id' => $id,
                    'usuario_id' => $usuario,
                    'detalle_ajuste_id' => $detalle,
                    'fecha_at' => $ahora,
                    'tipo' => 'AJUSTE',
                    'cantidad_delta' => $delta,
                    'saldo_posterior' => $saldo + $delta,
                    'costo_unitario' => $lote->costo_unitario,
                ]);
                Auditoria::registrar($usuario, 'AJUSTE_INVENTARIO', 'ajustes_inventario', $ajuste);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            abort(409, 'La solicitud ya se utilizó. Revisa el Kardex.');
        }

        return redirect()->route('inventario.kardex', $id)->with('success', 'Ajuste registrado.');
    }
}
