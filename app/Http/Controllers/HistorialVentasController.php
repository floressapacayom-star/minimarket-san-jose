<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HistorialVentasController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'folio' => ['nullable', 'string', 'max:30'],
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d', ...($request->filled('desde') ? ['after_or_equal:desde'] : [])],
        ], [
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);

        $ventas = DB::table('ventas as v')
            ->join('sesiones_caja as s', 's.id', '=', 'v.sesion_caja_id')
            ->join('users as u', 'u.id', '=', 's.usuario_id')
            ->select('v.id', 'v.folio', 'v.fecha_at', 'v.total', 'v.estado', 'v.cliente_nombre', 'u.name as cajero');

        if ($request->attributes->get('rol_codigo') === 'CAJERO') {
            $ventas->where('s.usuario_id', $request->user()->id);
        }

        if (!empty($filtros['folio'])) {
            $ventas->where('v.folio', 'like', '%'.$filtros['folio'].'%');
        }

        if (!empty($filtros['desde'])) {
            $inicio = Carbon::createFromFormat('!Y-m-d', $filtros['desde'], 'America/Lima')->utc();
            $ventas->where('v.fecha_at', '>=', $inicio);
        }

        if (!empty($filtros['hasta'])) {
            $fin = Carbon::createFromFormat('!Y-m-d', $filtros['hasta'], 'America/Lima')->addDay()->utc();
            $ventas->where('v.fecha_at', '<', $fin);
        }

        $ventas = $ventas->orderByDesc('v.fecha_at')->orderByDesc('v.id')->paginate(20)->appends($filtros);
        $pagos = DB::table('pagos_venta')->whereIn('venta_id', $ventas->pluck('id'))
            ->orderBy('id')->get(['venta_id', 'metodo', 'monto_aplicado'])->groupBy('venta_id');

        return view('ventas.historial', compact('ventas', 'pagos', 'filtros'));
    }
}
