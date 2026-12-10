<?php

namespace App\Http\Controllers;

use App\Services\InventarioInicial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioInicialController extends Controller
{
    public function index()
    {
        $productos = DB::table('productos')->where('activo', true)->orderBy('nombre')->get(['id', 'sku', 'nombre']);
        return view('inventario.inicial', compact('productos'));
    }

    public function guardar(Request $request, InventarioInicial $inventario)
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'integer', 'min:1'],
            'codigo' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/D'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'costo' => ['required', 'string', 'regex:/^\d{1,8}(\.\d{1,4})?$/D', 'numeric', 'min:0.0001'],
            'vencimiento' => ['nullable', 'date_format:Y-m-d'],
            'motivo' => ['required', 'string', 'max:250'],
        ]);
        $datos['codigo'] = strtoupper($datos['codigo']);
        $lote = $inventario->registrar($request->user()->id, $datos);
        return redirect()->route('inventario.kardex', $lote)->with('success', 'Inventario inicial registrado.');
    }
}
