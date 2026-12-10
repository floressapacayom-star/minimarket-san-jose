<?php

namespace App\Http\Controllers;

use App\Services\Auditoria;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate(['editar' => ['nullable', 'integer', 'min:1']]);
        $editado = isset($datos['editar']) ? User::findOrFail($datos['editar']) : null;
        $roles = DB::table('roles')->orderBy('nombre')->get();
        $usuarios = DB::table('users as u')->leftJoin('roles as r', 'r.id', '=', 'u.role_id')
            ->select('u.id', 'u.name', 'u.email', 'u.activo', 'r.nombre as rol')
            ->orderBy('u.name')->orderBy('u.id')->paginate(20);

        return view('usuarios.index', compact('editado', 'roles', 'usuarios'));
    }

    public function guardar(Request $request, ?int $id = null)
    {
        $email = Rule::unique('users', 'email');
        if ($id !== null) {
            $email->ignore($id);
        }

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $email],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'activo' => ['required', 'boolean'],
            'password' => [
                $id === null ? 'required' : 'nullable',
                'string',
                'min:12',
                'max:72',
                'confirmed',
                function ($campo, $valor, $fail) {
                    if (strlen($valor) > 72) {
                        $fail('La contraseña admite hasta 72 bytes.');
                    }
                },
            ],
        ]);

        try {
            DB::transaction(function () use ($request, $id, $datos) {
                // Todas las ediciones de cuentas toman primero el mismo bloqueo.
                $admin = DB::table('roles')->where('codigo', 'ADMINISTRADOR')->lockForUpdate()->first();
                abort_if($admin === null, 500);
                $actor = User::query()->lockForUpdate()->find($request->user()->id);
                abort_unless($actor && $actor->activo && (int) $actor->role_id === (int) $admin->id, 403);
                $usuario = $id === null ? new User() : User::query()->lockForUpdate()->findOrFail($id);
                $rol = (int) $datos['role_id'];
                $activo = (bool) $datos['activo'];
                $cambiaAcceso = (int) $usuario->role_id !== $rol || !$activo;

                if ($id !== null && (int) $id === (int) $actor->id && $cambiaAcceso) {
                    throw ValidationException::withMessages(['role_id' => 'Conserva tu cuenta activa con el rol Administrador.']);
                }

                if (
                    $id !== null && $usuario->activo && (int) $usuario->role_id === (int) $admin->id
                    && $cambiaAcceso && !User::where('role_id', $admin->id)->where('activo', true)->where('id', '<>', $id)->exists()
                ) {
                    throw ValidationException::withMessages(['role_id' => 'Debe quedar al menos un administrador activo.']);
                }

                if ($id !== null && $cambiaAcceso && DB::table('sesiones_caja')->where('usuario_abierto_key', $id)->exists()) {
                    throw ValidationException::withMessages(['role_id' => 'Cierra la sesión de caja del usuario antes de cambiar su acceso.']);
                }

                $usuario->name = $datos['name'];
                $usuario->email = $datos['email'];
                $usuario->role_id = $rol;
                $usuario->activo = $activo;
                if (!empty($datos['password'])) {
                    $usuario->password = $datos['password'];
                }
                $usuario->save();
                Auditoria::registrar($actor->id, $id === null ? 'USUARIO_CREADO' : 'USUARIO_ACTUALIZADO', 'users', $usuario->id);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Ese correo ya está registrado.']);
        }

        return redirect()->route('usuarios.index')->with('success', 'Usuario guardado.');
    }
}
