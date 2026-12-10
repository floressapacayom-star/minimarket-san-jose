<?php

namespace App\Http\Controllers;

use App\Services\VentaService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PuntoVentaController extends Controller
{
    public function index(Request $request)
    {
        $sesion = DB::table('sesiones_caja')->where('usuario_abierto_key', $request->user()->id)->first();
        $hoy = now('America/Lima')->toDateString();
        $productos = $sesion ? DB::table('productos as p')
            ->join('lotes as l', 'l.producto_id', '=', 'p.id')
            ->where('p.activo', true)->where('l.cantidad_disponible', '>', 0)
            ->where(function ($consulta) use ($hoy) {
                $consulta->where('l.vencimiento', '>=', $hoy)
                    ->orWhere(fn ($sinFecha) => $sinFecha->whereNull('l.vencimiento')->where('p.control_vencimiento', false));
            })
            ->select('p.id', 'p.sku', 'p.nombre', 'p.codigo_barras', 'p.precio_venta')
            ->selectRaw('SUM(l.cantidad_disponible) as stock')
            ->groupBy('p.id', 'p.sku', 'p.nombre', 'p.codigo_barras', 'p.precio_venta')
            ->orderBy('p.nombre')->get() : collect();
        $clientes = $sesion ? DB::table('clientes')->where('activo', true)
            ->orderBy('nombre')->get(['id', 'nombre', 'tipo_documento', 'numero_documento']) : collect();
        $descuentos = $sesion ? DB::table('autorizaciones_descuento')->where('cajero_id', $request->user()->id)
            ->whereNull('detalle_venta_id')->where('expira_at', '>', now('UTC'))
            ->orderBy('id')->get(['id', 'producto_id', 'importe', 'motivo']) : collect();
        $solicitud = (string) Str::uuid();

        return view('pos.index', compact('sesion', 'productos', 'solicitud', 'clientes', 'descuentos'));
    }

    public function guardar(Request $request, VentaService $servicio)
    {
        $importe = ['required', 'string', 'regex:/^\d{1,10}(\.\d{1,2})?$/D'];
        $datos = $request->validate([
            'solicitud' => ['required', 'uuid'],
            'cliente_id' => ['nullable', 'integer', 'min:1'],
            'efectivo' => ['nullable', ...array_slice($importe, 1)],
            'tarjeta' => ['nullable', ...array_slice($importe, 1)],
            'transferencia' => ['nullable', ...array_slice($importe, 1)],
            'referencia_tarjeta' => ['nullable', 'string', 'max:80'],
            'referencia_transferencia' => ['nullable', 'string', 'max:80'],
            'lineas' => ['required', 'array', 'min:1', 'max:30'],
            'lineas.*.producto_id' => ['required', 'integer', 'min:1', 'distinct'],
            'lineas.*.cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'lineas.*.precio' => $importe,
            'lineas.*.autorizacion_id' => ['nullable', 'integer', 'min:1', 'distinct'],
        ], [
            'efectivo.regex' => 'Ingresa un importe válido en soles.',
            'lineas.required' => 'Agrega al menos un producto.',
            'lineas.*.producto_id.distinct' => 'Agrupa las cantidades del mismo producto en una sola línea.',
        ]);

        try {
            $id = $servicio->confirmar($request->user()->id, $datos);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['venta' => 'No se confirmó la venta. Verifica el ticket o recarga para volver a intentar.']);
        }

        return redirect()->route('pos.ticket', $id);
    }

    public function ticket(Request $request, int $id)
    {
        $esAdmin = $request->attributes->get('rol_codigo') === 'ADMINISTRADOR';
        $venta = DB::table('ventas as v')->join('sesiones_caja as s', 's.id', '=', 'v.sesion_caja_id')
            ->join('users as u', 'u.id', '=', 's.usuario_id')
            ->where('v.id', $id)->when(! $esAdmin, fn ($q) => $q->where('s.usuario_id', $request->user()->id))
            ->select('v.*', 'u.name as cajero')->first();
        abort_if($venta === null, 404);

        $lineas = DB::table('detalle_ventas')->where('venta_id', $id)->orderBy('id')->get();
        $pagos = DB::table('pagos_venta')->where('venta_id', $id)->orderBy('id')->get();

        return view('pos.ticket', compact('venta', 'lineas', 'pagos', 'esAdmin'));
    }
}
