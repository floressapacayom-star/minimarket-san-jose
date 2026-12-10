<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValorizacionController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate(['buscar' => ['nullable', 'string', 'max:100']]);
        $buscar = $datos['buscar'] ?? '';
        $base = DB::table('lotes as l')->join('productos as p', 'p.id', '=', 'l.producto_id')
            ->where('l.cantidad_disponible', '>', 0)
            ->when($buscar !== '', fn ($q) => $q->where(fn ($f) => $f->where('p.nombre', 'like', '%'.$buscar.'%')
                ->orWhere('p.sku', 'like', '%'.$buscar.'%')->orWhere('l.codigo', 'like', '%'.$buscar.'%')));
        $total = (clone $base)->selectRaw('COALESCE(SUM(l.cantidad_disponible * l.costo_unitario), 0) AS valor')->value('valor');
        $lotes = $base->select('l.id', 'l.codigo', 'l.cantidad_disponible', 'l.costo_unitario', 'p.sku', 'p.nombre')
            ->selectRaw('l.cantidad_disponible * l.costo_unitario AS valor')
            ->orderBy('p.sku')->orderBy('l.id')->paginate(25)->withQueryString();

        return view('inventario.valorizacion', compact('buscar', 'total', 'lotes'));
    }
}
