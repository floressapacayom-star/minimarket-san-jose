<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:150'],
            'editar' => ['nullable', 'integer', 'min:1'],
        ]);

        $busqueda = $datos['buscar'] ?? '';
        $producto = isset($datos['editar'])
            ? DB::table('productos')->find($datos['editar'])
            : null;

        abort_if(isset($datos['editar']) && $producto === null, 404);

        $productos = DB::table('productos')
            ->join('categorias', 'categorias.id', '=', 'productos.categoria_id')
            ->join('unidades', 'unidades.id', '=', 'productos.unidad_id')
            ->select(
                'productos.*',
                'categorias.nombre as categoria',
                'unidades.nombre as unidad'
            )
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($filtro) use ($busqueda) {
                    $patron = '%'.$busqueda.'%';

                    $filtro->where('productos.nombre', 'like', $patron)
                        ->orWhere('productos.sku', 'like', $patron)
                        ->orWhere('productos.codigo_barras', 'like', $patron);
                });
            })
            ->orderBy('productos.nombre')
            ->orderBy('productos.id')
            ->paginate(15)
            ->appends(['buscar' => $busqueda]);

        return view('productos.index', [
            'productos' => $productos,
            'producto' => $producto,
            'categorias' => $this->opciones('categorias', $producto?->categoria_id),
            'unidades' => $this->opciones('unidades', $producto?->unidad_id),
            'busqueda' => $busqueda,
        ]);
    }

    public function guardar(Request $request, ?int $id = null): RedirectResponse
    {
        $producto = $id === null ? null : DB::table('productos')->find($id);
        abort_if($id !== null && $producto === null, 404);

        $sku = $request->input('sku');
        if (is_string($sku)) {
            $request->merge(['sku' => strtoupper(trim($sku))]);
        }

        $datos = $request->validate([
            'sku' => [
                'required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/',
                $this->reglaUnica('sku', $id),
            ],
            'codigo_barras' => [
                'nullable', 'string', 'max:50',
                $this->reglaUnica('codigo_barras', $id),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'categoria_id' => [
                'required', 'integer',
                $this->reglaCatalogo('categorias', $producto?->categoria_id),
            ],
            'unidad_id' => [
                'required', 'integer',
                $this->reglaCatalogo('unidades', $producto?->unidad_id),
            ],
            'precio_venta' => [
                'required', 'regex:/^\d{1,10}(\.\d{1,2})?$/',
                'numeric', 'min:0.01',
            ],
            'stock_minimo' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'control_vencimiento' => ['required', 'boolean'],
            'activo' => ['required', 'boolean'],
        ], [
            'required' => 'Completa este campo.',
            'sku.regex' => 'Usa letras sin tildes, números, guion o guion bajo.',
            'sku.unique' => 'Ya existe un producto con ese código interno.',
            'codigo_barras.unique' => 'Ya existe un producto con ese código de barras.',
            'categoria_id.exists' => 'Selecciona una categoría disponible.',
            'unidad_id.exists' => 'Selecciona una unidad disponible.',
            'precio_venta.regex' => 'Ingresa un precio con hasta dos decimales, por ejemplo 4.50.',
            'precio_venta.min' => 'El precio debe ser de al menos S/ 0.01.',
            'stock_minimo.integer' => 'El stock mínimo debe ser un número entero.',
            'stock_minimo.min' => 'El stock mínimo puede ser cero o mayor.',
        ]);

        $datos['updated_at'] = now();

        try {
            if ($id === null) {
                $datos['created_at'] = $datos['updated_at'];
                DB::table('productos')->insert($datos);
            } else {
                DB::table('productos')->where('id', $id)->update($datos);
            }
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'sku' => 'El código interno o el código de barras ya está registrado.',
            ]);
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto guardado correctamente.');
    }

    private function reglaUnica(string $campo, ?int $id)
    {
        $regla = Rule::unique('productos', $campo);

        return $id === null ? $regla : $regla->ignore($id);
    }

    private function reglaCatalogo(string $tabla, ?int $idActual)
    {
        return Rule::exists($tabla, 'id')->where(function ($consulta) use ($idActual) {
            $consulta->where(function ($disponibles) use ($idActual) {
                $disponibles->where('activo', true);

                if ($idActual !== null) {
                    $disponibles->orWhere('id', $idActual);
                }
            });
        });
    }

    private function opciones(string $tabla, ?int $idActual)
    {
        return DB::table($tabla)
            ->where(function ($consulta) use ($idActual) {
                $consulta->where('activo', true);

                if ($idActual !== null) {
                    $consulta->orWhere('id', $idActual);
                }
            })
            ->orderBy('nombre')
            ->get();
    }
}