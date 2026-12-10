<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(Request $request): View
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:150'],
            'editar' => ['nullable', 'integer', 'min:1'],
        ]);

        $puedeEditar = $request->attributes->get('rol_codigo') === 'ADMINISTRADOR';
        $proveedor = null;

        if (isset($datos['editar'])) {
            abort_unless($puedeEditar, 403);

            $proveedor = DB::table('proveedores')->find($datos['editar']);
            abort_if($proveedor === null, 404);
        }

        $busqueda = $datos['buscar'] ?? '';

        $proveedores = DB::table('proveedores')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($filtro) use ($busqueda) {
                    $patron = '%'.$busqueda.'%';

                    $filtro->where('razon_social', 'like', $patron)
                        ->orWhere('numero_documento', 'like', $patron);
                });
            })
            ->orderBy('razon_social')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('proveedores.index', compact(
            'proveedores',
            'proveedor',
            'puedeEditar',
            'busqueda',
        ));
    }

    public function guardar(Request $request, ?int $id = null): RedirectResponse
    {
        if ($id !== null) {
            abort_unless(DB::table('proveedores')->where('id', $id)->exists(), 404);
        }

        $numero = $request->input('numero_documento');

        if (is_string($numero)) {
            $request->merge(['numero_documento' => strtoupper(trim($numero))]);
        }

        $datos = $request->validate([
            'tipo_documento' => ['required', Rule::in(['RUC', 'DNI', 'OTRO'])],
            'numero_documento' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/'],
            'razon_social' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'activo' => ['required', 'boolean'],
        ], [
            'required' => 'Completa este campo.',
            'tipo_documento.in' => 'Elige un tipo de documento válido.',
            'numero_documento.regex' => 'Usa letras sin tilde, números o guiones.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'activo.boolean' => 'Selecciona un estado válido.',
        ]);

        $longitudDocumento = match ($datos['tipo_documento']) {
            'RUC' => 11,
            'DNI' => 8,
            default => null,
        };

        if (
            $longitudDocumento !== null
            && ! preg_match('/^\d{'.$longitudDocumento.'}$/D', $datos['numero_documento'])
        ) {
            throw ValidationException::withMessages([
                'numero_documento' => "El {$datos['tipo_documento']} debe tener {$longitudDocumento} dígitos.",
            ]);
        }

        $duplicado = DB::table('proveedores')
            ->where('tipo_documento', $datos['tipo_documento'])
            ->where('numero_documento', $datos['numero_documento'])
            ->when($id !== null, fn ($consulta) => $consulta->where('id', '<>', $id))
            ->exists();

        if ($duplicado) {
            throw ValidationException::withMessages([
                'numero_documento' => 'Ya existe un proveedor con ese tipo y número de documento.',
            ]);
        }

        $datos['updated_at'] = now();

        try {
            if ($id === null) {
                $datos['created_at'] = $datos['updated_at'];
                DB::table('proveedores')->insert($datos);
            } else {
                DB::table('proveedores')->where('id', $id)->update($datos);
            }
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'numero_documento' => 'Ya existe un proveedor con ese tipo y número de documento.',
            ]);
        }

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor guardado correctamente.');
    }
}