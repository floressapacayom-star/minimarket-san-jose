<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdministracionController extends Controller
{
    public function index()
    {
        $cajeros = DB::table('users as u')->join('roles as r', 'r.id', '=', 'u.role_id')
            ->where('r.codigo', 'CAJERO')->where('u.activo', true)->orderBy('u.name')->get(['u.id', 'u.name']);
        $productos = DB::table('productos')->where('activo', true)->orderBy('nombre')->get(['id', 'sku', 'nombre']);
        $autorizaciones = DB::table('autorizaciones_descuento as a')
            ->join('users as u', 'u.id', '=', 'a.cajero_id')->join('productos as p', 'p.id', '=', 'a.producto_id')
            ->select('a.*', 'u.name', 'p.nombre')->orderByDesc('a.id')->limit(15)->get();
        $auditoria = DB::table('auditorias as a')->join('users as u', 'u.id', '=', 'a.usuario_id')
            ->select('a.*', 'u.name')->orderByDesc('a.id')->paginate(20);

        return view('administracion.control', compact('cajeros', 'productos', 'autorizaciones', 'auditoria'));
    }

    public function autorizar(Request $request)
    {
        $datos = $request->validate([
            'cajero_id' => ['required', 'integer', 'min:1'],
            'producto_id' => ['required', 'integer', 'min:1'],
            'importe' => ['required', 'string', 'regex:/^\d{1,10}(\.\d{1,2})?$/D', 'numeric', 'min:0.01'],
            'motivo' => ['required', 'string', 'max:250'],
        ]);

        DB::transaction(function () use ($datos, $request) {
            $cajero = DB::table('users as u')->join('roles as r', 'r.id', '=', 'u.role_id')
                ->where('u.id', $datos['cajero_id'])->where('r.codigo', 'CAJERO')->where('u.activo', true)->exists();
            $producto = DB::table('productos')->where('id', $datos['producto_id'])->where('activo', true)->exists();
            if (!$cajero || !$producto) {
                throw ValidationException::withMessages(['importe' => 'El cajero y el producto deben estar activos.']);
            }
            $ahora = now('UTC');
            $id = DB::table('autorizaciones_descuento')->insertGetId($datos + [
                'administrador_id' => $request->user()->id,
                'expira_at' => $ahora->copy()->addMinutes(30),
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
            Auditoria::registrar($request->user()->id, 'AUTORIZACION_DESCUENTO', 'autorizaciones_descuento', $id);
        });
        return redirect()->route('administracion.control')->with('success', 'Descuento autorizado por 30 minutos.');
    }

    public function configurar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'pie_ticket' => ['nullable', 'string', 'max:250'],
        ]);
        DB::transaction(function () use ($datos, $request) {
            foreach (['nombre', 'direccion', 'pie_ticket'] as $clave) {
                DB::table('configuraciones')->upsert([
                    ['clave' => $clave, 'valor' => $datos[$clave] ?? ''],
                ], ['clave'], ['valor']);
            }
            Auditoria::registrar($request->user()->id, 'CONFIGURACION_ACTUALIZADA', 'configuraciones', 0);
        });
        return redirect()->route('administracion.control')->with('success', 'Datos del negocio guardados.');
    }
}
