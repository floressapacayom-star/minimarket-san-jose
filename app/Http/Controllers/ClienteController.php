<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:150'],
            'editar' => ['nullable', 'integer', 'min:1'],
        ]);

        $puedeEditar = true;
        $cliente = null;

        if (isset($datos['editar'])) {
            abort_unless($puedeEditar, 403);

            $cliente = DB::table('clientes')->find($datos['editar']);
            abort_if($cliente === null, 404);
        }

        $busqueda = $datos['buscar'] ?? '';

        $clientes = DB::table('clientes')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($filtro) use ($busqueda) {
                    $patron = '%'.$busqueda.'%';

                    $filtro->where('nombre', 'like', $patron)
                        ->orWhere('numero_documento', 'like', $patron);
                });
            })
            ->orderBy('nombre')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('clientes.index', compact(
            'clientes',
            'cliente',
            'puedeEditar',
            'busqueda',
        ));
    }

    public function guardar(Request $request, ?int $id = null): RedirectResponse
    {
        if ($id !== null) {
            abort_unless(DB::table('clientes')->where('id', $id)->exists(), 404);
        }

        $numero = $request->input('numero_documento');

        if (is_string($numero)) {
            $request->merge(['numero_documento' => strtoupper(trim($numero))]);
        }

        $datos = $request->validate([
            'tipo_documento' => ['required', Rule::in(['RUC', 'DNI', 'OTRO'])],
            'numero_documento' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/'],
            'nombre' => ['required', 'string', 'max:150'],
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

        $duplicado = DB::table('clientes')
            ->where('tipo_documento', $datos['tipo_documento'])
            ->where('numero_documento', $datos['numero_documento'])
            ->when($id !== null, fn ($consulta) => $consulta->where('id', '<>', $id))
            ->exists();

        if ($duplicado) {
            throw ValidationException::withMessages([
                'numero_documento' => 'Ya existe un cliente con ese tipo y número de documento.',
            ]);
        }

        $datos['updated_at'] = now();

        try {
            if ($id === null) {
                $datos['created_at'] = $datos['updated_at'];
                DB::table('clientes')->insert($datos);
            } else {
                DB::table('clientes')->where('id', $id)->update($datos);
            }
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'numero_documento' => 'Ya existe un cliente con ese tipo y número de documento.',
            ]);
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente guardado correctamente.');
    }
}