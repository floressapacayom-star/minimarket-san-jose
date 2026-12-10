<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        $codigo = DB::table('roles')
            ->where('id', $usuario->role_id)
            ->value('codigo');

        if (!$usuario->activo || $codigo === null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        abort_unless(in_array($codigo, $roles, true), 403);

        $request->attributes->set('rol_codigo', $codigo);

        foreach (DB::table('configuraciones')->pluck('valor', 'clave') as $clave => $valor) {
            if (in_array($clave, ['nombre', 'direccion', 'pie_ticket'], true)) {
                config(['negocio.' . $clave => $valor]);
            }
        }

        return $next($request);
    }
}