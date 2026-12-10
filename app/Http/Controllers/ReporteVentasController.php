<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReporteVentasController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d'],
            'cajero' => ['nullable', 'integer', 'min:1'],
            'producto' => ['nullable', 'integer', 'min:1'],
            'estado' => ['nullable', 'in:CONFIRMADA,ANULADA'],
            'formato' => ['nullable', 'in:csv'],
        ]);
        $hoy = now('America/Lima')->toDateString();
        $desde = $datos['desde'] ?? $hoy;
        $hasta = $datos['hasta'] ?? $desde;
        $inicio = Carbon::createFromFormat('!Y-m-d', $desde, 'America/Lima');
        $fin = Carbon::createFromFormat('!Y-m-d', $hasta, 'America/Lima');
        if ($fin->lt($inicio) || $inicio->diffInDays($fin) > 365) {
            throw ValidationException::withMessages(['hasta' => 'Elige un rango ordenado de hasta 366 días.']);
        }

        $rango = [$inicio->copy()->utc(), $fin->copy()->addDay()->utc()];
        $cajero = $datos['cajero'] ?? null;
        $producto = $datos['producto'] ?? null;
        $estado = $datos['estado'] ?? null;
        $detalle = DB::table('detalle_ventas')
            ->when($producto, fn($q) => $q->where('producto_id', $producto))
            ->select('venta_id')
            ->selectRaw('SUM(cantidad * precio_unitario) AS bruto, SUM(descuento) AS descuentos, SUM(importe) AS cobrado, SUM(costo_total) AS costo')
            ->groupBy('venta_id');

        $ventas = DB::table('ventas as v')->joinSub($detalle, 'dv', 'dv.venta_id', '=', 'v.id')
            ->join('sesiones_caja as s', 's.id', '=', 'v.sesion_caja_id')
            ->whereIn('v.estado', ['CONFIRMADA', 'ANULADA'])
            ->when($estado, fn($q) => $q->where('v.estado', $estado))
            ->when($cajero, fn($q) => $q->where('s.usuario_id', $cajero))
            ->where('v.fecha_at', '>=', $rango[0])->where('v.fecha_at', '<', $rango[1])
            ->selectRaw("DATE(CONVERT_TZ(v.fecha_at, '+00:00', '-05:00')) AS dia")
            ->selectRaw('COUNT(*) AS operaciones, SUM(dv.bruto) AS bruto, SUM(dv.descuentos) AS descuentos, SUM(dv.cobrado) AS cobrado, 0 AS reembolsado, 0 AS anulaciones, SUM(dv.costo) AS costo, 0 AS costo_reintegrado')
            ->groupBy('dia');

        $detalleReembolso = DB::table('detalle_devoluciones as dd')
            ->join('asignaciones_venta_lote as a', 'a.id', '=', 'dd.asignacion_venta_lote_id')
            ->join('detalle_ventas as dv', 'dv.id', '=', 'a.detalle_venta_id')
            ->when($producto, fn($q) => $q->where('dv.producto_id', $producto))
            ->select('dd.devolucion_id')
            ->selectRaw("SUM(dd.importe) AS importe, SUM(CASE WHEN dd.destino = 'REINTEGRAR' THEN dd.costo ELSE 0 END) AS costo_reintegrado")
            ->groupBy('dd.devolucion_id');

        $reembolsos = DB::table('devoluciones as d')->joinSub($detalleReembolso, 'dd', 'dd.devolucion_id', '=', 'd.id')
            ->join('ventas as v', 'v.id', '=', 'd.venta_id')->join('sesiones_caja as s', 's.id', '=', 'v.sesion_caja_id')
            ->when($estado, fn($q) => $q->where('v.estado', $estado))
            ->when($cajero, fn($q) => $q->where('s.usuario_id', $cajero))
            ->where('d.fecha_at', '>=', $rango[0])->where('d.fecha_at', '<', $rango[1])
            ->selectRaw("DATE(CONVERT_TZ(d.fecha_at, '+00:00', '-05:00')) AS dia")
            ->selectRaw('0 AS operaciones, 0 AS bruto, 0 AS descuentos, 0 AS cobrado, SUM(dd.importe) AS reembolsado')
            ->selectRaw('SUM(CASE WHEN d.tipo = ? THEN 1 ELSE 0 END) AS anulaciones, 0 AS costo, SUM(dd.costo_reintegrado) AS costo_reintegrado', ['ANULACION'])
            ->groupBy('dia');

        $base = DB::query()->fromSub($ventas->unionAll($reembolsos), 'actividad');
        $columnas = 'COALESCE(SUM(operaciones), 0) AS operaciones, COALESCE(SUM(bruto), 0) AS bruto, COALESCE(SUM(descuentos), 0) AS descuentos, COALESCE(SUM(cobrado), 0) AS cobrado, COALESCE(SUM(reembolsado), 0) AS reembolsado, COALESCE(SUM(anulaciones), 0) AS anulaciones, COALESCE(SUM(cobrado - reembolsado), 0) AS neto, COALESCE(SUM(costo - costo_reintegrado), 0) AS costo_neto, COALESCE(SUM(cobrado - reembolsado - costo + costo_reintegrado), 0) AS margen';
        $dias = (clone $base)->select('dia')->selectRaw($columnas)->groupBy('dia')->orderByDesc('dia')->get();
        $totales = $base->selectRaw($columnas)->first();

        if (($datos['formato'] ?? null) === 'csv') {
            return response()->streamDownload(function () use ($dias, $totales) {
                $salida = fopen('php://output', 'w');
                fwrite($salida, "\xEF\xBB\xBF");
                fputcsv($salida, ['Fecha', 'Ventas', 'Bruto', 'Descuentos', 'Cobrado', 'Reembolsos', 'Anulaciones', 'Neto', 'Costo neto', 'Margen referencial'], ';', '"', '');
                foreach ($dias as $dia) {
                    fputcsv($salida, [
                        $dia->dia,
                        $dia->operaciones,
                        $dia->bruto,
                        $dia->descuentos,
                        $dia->cobrado,
                        $dia->reembolsado,
                        $dia->anulaciones,
                        $dia->neto,
                        $dia->costo_neto,
                        $dia->margen
                    ], ';', '"', '');
                }
                fputcsv($salida, [
                    'Total',
                    $totales->operaciones,
                    $totales->bruto,
                    $totales->descuentos,
                    $totales->cobrado,
                    $totales->reembolsado,
                    $totales->anulaciones,
                    $totales->neto,
                    $totales->costo_neto,
                    $totales->margen
                ], ';', '"', '');
                fclose($salida);
            }, "ventas-{$desde}-{$hasta}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $cajeros = DB::table('users as u')->whereExists(fn($q) => $q->selectRaw('1')->from('sesiones_caja as s')->whereColumn('s.usuario_id', 'u.id'))
            ->orderBy('u.name')->get(['u.id', 'u.name']);
        $productos = DB::table('productos')->orderBy('nombre')->get(['id', 'nombre', 'sku']);
        $gastos = DB::table('gastos')->where('fecha_at', '>=', $rango[0])->where('fecha_at', '<', $rango[1])->sum('importe');

        return view('ventas.reporte', compact('desde', 'hasta', 'dias', 'totales', 'cajeros', 'productos', 'gastos', 'cajero', 'producto', 'estado'));
    }
}
