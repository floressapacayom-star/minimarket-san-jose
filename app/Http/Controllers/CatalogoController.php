<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(string $catalogo): View
    {
        $tabla = $this->tabla($catalogo);

        return view('catalogos.index', [
            'catalogo' => $catalogo,
            'titulo' => $catalogo === 'categorias' ? 'Categorías' : 'Unidades de venta',
            'registros' => DB::table($tabla)->orderBy('nombre')->get(),
        ]);
    }

    public function guardar(
        Request $request,
        string $catalogo,
        ?int $id = null
    ): RedirectResponse {
        $tabla = $this->tabla($catalogo);
        $registro = null;

        if ($id !== null) {
            $registro = DB::table($tabla)->where('id', $id)->first();
            abort_if($registro === null, 404);
        }

        $codigo = $request->input('codigo');

        if (is_string($codigo)) {
            $request->merge(['codigo' => strtoupper(trim($codigo))]);
        }

        $codigoUnico = Rule::unique($tabla, 'codigo');
        $nombreUnico = Rule::unique($tabla, 'nombre');

        if ($registro !== null) {
            $codigoUnico->ignore($registro->id);
            $nombreUnico->ignore($registro->id);
        }

        $datos = $request->validate([
            'codigo' => [
                'required',
                'string',
                $catalogo === 'categorias' ? 'max:20' : 'max:12',
                'regex:/^[A-Z0-9_-]+$/',
                $codigoUnico,
            ],
            'nombre' => [
                'required',
                'string',
                $catalogo === 'categorias' ? 'max:80' : 'max:60',
                $nombreUnico,
            ],
            'activo' => ['required', 'boolean'],
        ], [
            'codigo.required' => 'Ingresa el código.',
            'codigo.string' => 'El código debe ser texto.',
            'codigo.max' => 'El código supera la longitud permitida.',
            'codigo.regex' => 'Usa letras sin tildes, números, guion o guion bajo.',
            'codigo.unique' => 'Este código ya existe en el catálogo.',
            'nombre.required' => 'Ingresa el nombre.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre supera la longitud permitida.',
            'nombre.unique' => 'Este nombre ya existe en el catálogo.',
            'activo.required' => 'Selecciona el estado.',
            'activo.boolean' => 'Selecciona un estado válido.',
        ]);

        $datos['updated_at'] = now();

        if ($registro === null) {
            $datos['created_at'] = $datos['updated_at'];
            DB::table($tabla)->insert($datos);
        } else {
            DB::table($tabla)->where('id', $registro->id)->update($datos);
        }

        return redirect()
            ->route('catalogos.index', ['catalogo' => $catalogo])
            ->with('success', 'Registro guardado correctamente.');
    }

    private function tabla(string $catalogo): string
    {
        return match ($catalogo) {
            'categorias' => 'categorias',
            'unidades' => 'unidades',
            default => abort(404),
        };
    }
}