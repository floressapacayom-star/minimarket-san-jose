<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $rol = $request->attributes->get('rol_codigo');
        $hoy = now('America/Lima')->startOfDay();
        $desde = $hoy->copy()->utc();
        $hasta = $hoy->copy()->addDay()->utc();
        $indicadores = [];
        $ventas = collect();

        if ($rol === 'ADMINISTRADOR') {
            $bruto = DB::table('ventas')->whereIn('estado', ['CONFIRMADA', 'ANULADA'])
                ->where('fecha_at', '>=', $desde)->where('fecha_at', '<', $hasta)->sum('total');
            $reembolsos = DB::table('devoluciones')->where('fecha_at', '>=', $desde)
                ->where('fecha_at', '<', $hasta)->sum('total');
            $indicadores['Ventas netas de hoy'] = 'S/ ' . bcsub((string) $bruto, (string) $reembolsos, 2);
            $indicadores['Cajas abiertas'] = DB::table('sesiones_caja')->where('estado', 'ABIERTA')->count();
            $ventas = DB::table('ventas')->latest('id')->limit(5)->get(['id', 'folio', 'cliente_nombre', 'total', 'estado']);
        }

        if ($rol === 'CAJERO') {
            $sesion = DB::table('sesiones_caja')->where('usuario_abierto_key', $request->user()->id)->first();
            $indicadores['Mi caja'] = $sesion ? 'Abierta' : 'Cerrada';
            if ($sesion) {
                $saldo = DB::table('movimientos_caja')->where('sesion_caja_id', $sesion->id)->sum('importe_delta');
                $indicadores['Efectivo esperado'] = 'S/ ' . bcadd((string) $saldo, '0', 2);
            }
            $ventas = DB::table('ventas as v')->join('sesiones_caja as s', 's.id', '=', 'v.sesion_caja_id')
                ->where('s.usuario_id', $request->user()->id)->orderByDesc('v.id')->limit(5)
                ->get(['v.id', 'v.folio', 'v.cliente_nombre', 'v.total', 'v.estado']);
        }

        if ($rol !== 'CAJERO') {
            $saldos = DB::table('lotes as lote')->join('productos as prod', 'prod.id', '=', 'lote.producto_id')
                ->where(function ($q) use ($hoy) {
                    $q->where('lote.vencimiento', '>=', $hoy->toDateString())
                        ->orWhere(fn($q) => $q->whereNull('lote.vencimiento')->where('prod.control_vencimiento', false));
                })
                ->select('lote.producto_id')->selectRaw('SUM(lote.cantidad_disponible) AS saldo')->groupBy('lote.producto_id');
            $indicadores['Productos activos'] = DB::table('productos')->where('activo', true)->count();
            $indicadores['Productos en el mínimo o por debajo'] = DB::table('productos as p')
                ->leftJoinSub($saldos, 'l', 'l.producto_id', '=', 'p.id')->where('p.activo', true)
                ->whereRaw('COALESCE(l.saldo, 0) <= p.stock_minimo')->count();
            $indicadores['Lotes que vencen en 30 días'] = DB::table('lotes')->where('cantidad_disponible', '>', 0)
                ->whereBetween('vencimiento', [$hoy->toDateString(), $hoy->copy()->addDays(30)->toDateString()])->count();
        }

        return view('dashboard', compact('rol', 'indicadores', 'ventas'));
    }
}
