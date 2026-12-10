<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate(['buscar' => ['nullable', 'string', 'max:150']]);
        $buscar = $datos['buscar'] ?? '';
        $hoy = now('America/Lima')->toDateString();
        $limite = now('America/Lima')->addDays(30)->toDateString();

        $saldos = DB::table('lotes as lote')->join('productos as prod', 'prod.id', '=', 'lote.producto_id')
            ->select('lote.producto_id')
            ->selectRaw('SUM(lote.cantidad_disponible) AS fisico')
            ->selectRaw('SUM(CASE WHEN lote.vencimiento >= ? OR (lote.vencimiento IS NULL AND prod.control_vencimiento = 0) THEN lote.cantidad_disponible ELSE 0 END) AS vendible', [$hoy])
            ->groupBy('lote.producto_id');

        $productos = DB::table('productos as p')->leftJoinSub($saldos, 's', 's.producto_id', '=', 'p.id')
            ->select('p.id', 'p.sku', 'p.nombre', 'p.activo', 'p.stock_minimo')
            ->selectRaw('COALESCE(s.fisico, 0) AS fisico, CASE WHEN p.activo = 1 THEN COALESCE(s.vendible, 0) ELSE 0 END AS vendible')
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($filtro) use ($buscar) {
                    $filtro->where('p.sku', 'like', '%'.$buscar.'%')->orWhere('p.nombre', 'like', '%'.$buscar.'%');
                });
            })
            ->orderBy('p.nombre')->orderBy('p.id')->paginate(15)->withQueryString();

        $lotes = DB::table('lotes')->whereIn('producto_id', $productos->pluck('id'))
            ->orderByRaw('CASE WHEN vencimiento IS NULL THEN 1 ELSE 0 END')
            ->orderBy('vencimiento')->orderBy('id')->get()->groupBy('producto_id');

        return view('inventario.index', compact('productos', 'lotes', 'buscar', 'hoy', 'limite'));
    }

    public function kardex(int $id)
    {
        $lote = DB::table('lotes as l')->join('productos as p', 'p.id', '=', 'l.producto_id')
            ->select('l.*', 'p.nombre', 'p.sku')
            ->selectSub(DB::table('movimientos_inventario as ultimo')->selectRaw('COALESCE(MAX(ultimo.id), 0)')
                ->whereColumn('ultimo.lote_id', 'l.id'), 'ultimo_movimiento')
            ->where('l.id', $id)->first();

        abort_if($lote === null, 404);

        $movimientos = DB::table('movimientos_inventario as m')
            ->join('users as u', 'u.id', '=', 'm.usuario_id')
            ->leftJoin('detalle_compras as d', 'd.id', '=', 'm.detalle_compra_id')
            ->leftJoin('compras as c', 'c.id', '=', 'd.compra_id')
            ->leftJoin('asignaciones_venta_lote as a', 'a.id', '=', 'm.asignacion_venta_lote_id')
            ->leftJoin('detalle_ventas as dv', 'dv.id', '=', 'a.detalle_venta_id')
            ->leftJoin('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->leftJoin('detalle_ajustes as da', 'da.id', '=', 'm.detalle_ajuste_id')
            ->leftJoin('ajustes_inventario as ai', 'ai.id', '=', 'da.ajuste_id')
            ->leftJoin('detalle_devoluciones as dd', 'dd.id', '=', 'm.detalle_devolucion_id')
            ->leftJoin('devoluciones as dev', 'dev.id', '=', 'dd.devolucion_id')
            ->leftJoin('ventas as vd', 'vd.id', '=', 'dev.venta_id')
            ->where('m.lote_id', $id)
            ->select('m.*', 'u.name as operador', 'c.id as compra_id', 'c.referencia', 'v.id as venta_id', 'v.folio', 'ai.motivo as motivo_ajuste', 'ai.tipo as tipo_ajuste', 'vd.folio as folio_devolucion')
            ->orderByDesc('m.fecha_at')->orderByDesc('m.id')->paginate(25);

        return view('inventario.kardex', compact('lote', 'movimientos'));
    }
}
