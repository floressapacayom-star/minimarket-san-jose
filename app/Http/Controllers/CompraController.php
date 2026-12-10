<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    public function index()
    {
        $compras = DB::table('compras')->join('proveedores', 'proveedores.id', '=', 'compras.proveedor_id')
            ->select('compras.*', 'proveedores.razon_social')->orderByDesc('compras.id')->paginate(15);
        return view('compras.index', compact('compras'));
    }

    public function formulario(?int $id = null)
    {
        $compra = $id === null ? null : DB::table('compras')->find($id);
        abort_if($id !== null && !$compra, 404);
        $lineas = $compra ? $this->lineas($id) : collect();
        $proveedores = DB::table('proveedores')->where('activo', true)->orderBy('razon_social')->get();
        $productos = DB::table('productos')->where('activo', true)->orderBy('nombre')->get();
        $solicitud = (string) Str::uuid();
        return view('compras.formulario', compact('compra', 'lineas', 'proveedores', 'productos', 'solicitud'));
    }

    public function guardar(Request $request, ?int $id = null)
    {
        $datos = $request->validate([
            'proveedor_id' => ['required', 'integer', Rule::exists('proveedores', 'id')->where('activo', true)],
            'referencia' => ['required', 'string', 'max:50', Rule::unique('compras')->where('proveedor_id', (int) $request->input('proveedor_id'))->ignore($id)],
            'observacion' => ['nullable', 'string', 'max:250'],
            'lineas' => ['required', 'array', 'min:1', 'max:30'],
            'lineas.*.producto_id' => ['required', 'integer', Rule::exists('productos', 'id')->where('activo', true)],
            'lineas.*.cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'lineas.*.costo_unitario' => ['required', 'numeric', 'min:0.0001', 'regex:/^\d{1,8}(\.\d{1,4})?$/D'],
        ], ['referencia.unique' => 'El proveedor ya tiene una compra con esa referencia.']);

        $total = 0;
        $detalles = [];

        foreach ($datos['lineas'] as $linea) {
            [$entero, $fraccion] = array_pad(explode('.', (string) $linea['costo_unitario'], 2), 2, '');
            $costo = (int) $entero * 10000 + (int) str_pad($fraccion, 4, '0');
            $importe = intdiv($costo * (int) $linea['cantidad'] + 50, 100);
            $total += $importe;
            $detalles[] = [
                'producto_id' => $linea['producto_id'],
                'cantidad' => $linea['cantidad'],
                'costo_unitario' => $linea['costo_unitario'],
                'importe' => $this->soles($importe),
                'codigo_lote' => '',
                'created_at' => now('UTC'),
                'updated_at' => now('UTC'),
            ];
        }

        if ($total > 999999999999) {
            throw ValidationException::withMessages(['lineas' => 'El total excede el importe permitido.']);
        }

        try {
            $compraId = DB::transaction(function () use ($request, $id, $datos, $total, $detalles) {
                $cabecera = [
                    'proveedor_id' => $datos['proveedor_id'],
                    'referencia' => $datos['referencia'],
                    'observacion' => $datos['observacion'] ?? null,
                    'total' => $this->soles($total),
                    'updated_at' => now('UTC'),
                ];

                if ($id === null) {
                    $id = DB::table('compras')->insertGetId($cabecera + [
                        'usuario_id' => $request->user()->id,
                        'created_at' => now('UTC'),
                    ]);
                } else {
                    $this->bloquearBorrador($id);
                    DB::table('compras')->where('id', $id)->update($cabecera);
                    DB::table('detalle_compras')->where('compra_id', $id)->delete();
                }

                foreach ($detalles as $detalle) {
                    DB::table('detalle_compras')->insert($detalle + ['compra_id' => $id]);
                }

                return $id;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['referencia' => 'La referencia ya existe para ese proveedor.']);
        }

        return redirect()->route('compras.show', $compraId)->with('success', 'Borrador guardado.');
    }

    public function recibir(Request $request, int $id)
    {
        $datos = $request->validate([
            'solicitud' => ['required', 'uuid'],
            'lotes' => ['required', 'array', 'max:30'],
            'lotes.*.codigo' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/D'],
            'lotes.*.vencimiento' => ['nullable', 'date_format:Y-m-d'],
        ]);

        try {
            DB::transaction(function () use ($request, $datos, $id) {
                $compra = DB::table('compras')->where('id', $id)->lockForUpdate()->first();
                abort_if(!$compra, 404);

                if ($compra->estado === 'RECIBIDA' && $compra->idempotencia === $datos['solicitud']) {
                    return;
                }

                abort_unless($compra->estado === 'BORRADOR', 409, 'La compra ya no está en borrador.');

                $proveedor = DB::table('proveedores')->lockForUpdate()->find($compra->proveedor_id);
                $lineas = $this->lineas($id);
                $productos = DB::table('productos')->whereIn('id', $lineas->pluck('producto_id'))
                    ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

                if (
                    !$proveedor->activo || $lineas->isEmpty()
                    || count($datos['lotes']) !== $lineas->count()
                ) {
                    throw ValidationException::withMessages(['lotes' => 'Revisa el proveedor y las líneas del borrador.']);
                }

                $ahora = now('UTC');
                $hoy = now('America/Lima')->toDateString();

                foreach ($lineas as $linea) {
                    $lote = $datos['lotes'][$linea->id] ?? [];
                    $codigo = strtoupper($lote['codigo'] ?? '');
                    $vence = $lote['vencimiento'] ?? null;
                    $producto = $productos[$linea->producto_id];

                    if (
                        $codigo === '' || !$producto->activo || ($producto->control_vencimiento && !$vence)
                        || ($vence && $vence < $hoy)
                    ) {
                        throw ValidationException::withMessages([
                            'lotes' => "Revisa el lote y vencimiento de {$linea->producto}. El producto debe estar activo.",
                        ]);
                    }

                    $loteId = DB::table('lotes')->insertGetId([
                        'producto_id' => $linea->producto_id,
                        'detalle_compra_id' => $linea->id,
                        'codigo' => $codigo,
                        'vencimiento' => $vence,
                        'ingreso_at' => $ahora,
                        'costo_unitario' => $linea->costo_unitario,
                        'cantidad_disponible' => $linea->cantidad,
                        'created_at' => $ahora,
                        'updated_at' => $ahora,
                    ]);

                    DB::table('movimientos_inventario')->insert([
                        'lote_id' => $loteId,
                        'usuario_id' => $request->user()->id,
                        'detalle_compra_id' => $linea->id,
                        'fecha_at' => $ahora,
                        'tipo' => 'COMPRA',
                        'cantidad_delta' => $linea->cantidad,
                        'saldo_posterior' => $linea->cantidad,
                        'costo_unitario' => $linea->costo_unitario,
                        'created_at' => $ahora,
                        'updated_at' => $ahora,
                    ]);

                    DB::table('detalle_compras')->where('id', $linea->id)->update([
                        'codigo_lote' => $codigo,
                        'vencimiento' => $vence,
                        'updated_at' => $ahora,
                    ]);
                }

                DB::table('compras')->where('id', $id)->update([
                    'estado' => 'RECIBIDA',
                    'recepcion_at' => $ahora,
                    'idempotencia' => $datos['solicitud'],
                    'updated_at' => $ahora,
                ]);
                Auditoria::registrar($request->user()->id, 'COMPRA_RECIBIDA', 'compras', $id);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['lotes' => 'Algún código de lote ya existe para el producto o la solicitud ya fue utilizada.']);
        }

        return redirect()->route('compras.show', $id)->with('success', 'Recepción confirmada. Las existencias se actualizaron.');
    }

    public function cancelar(int $id)
    {
        DB::transaction(function () use ($id) {
            $this->bloquearBorrador($id);
            DB::table('compras')->where('id', $id)->update(['estado' => 'CANCELADA', 'updated_at' => now('UTC')]);
        });

        return redirect()->route('compras.show', $id)->with('success', 'Borrador cancelado.');
    }

    private function bloquearBorrador(int $id): void
    {
        $compra = DB::table('compras')->where('id', $id)->lockForUpdate()->first();
        abort_if(!$compra, 404);
        abort_unless($compra->estado === 'BORRADOR', 409, 'La compra ya no está en borrador.');
    }

    private function lineas(int $id)
    {
        return DB::table('detalle_compras')->join('productos', 'productos.id', '=', 'detalle_compras.producto_id')
            ->where('compra_id', $id)->select('detalle_compras.*', 'productos.nombre as producto', 'productos.control_vencimiento')
            ->orderBy('detalle_compras.id')->get();
    }

    private function soles(int $centimos): string
    {
        return intdiv($centimos, 100) . '.' . str_pad((string) ($centimos % 100), 2, '0', STR_PAD_LEFT);
    }
}
