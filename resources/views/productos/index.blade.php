@extends('layouts.app')

@section('title', 'Productos')
@section('page_title', 'Productos')

@section('content')
    @php
        $puedeEditar = request()->attributes->get('rol_codigo') === 'ADMINISTRADOR';
        $campos = [
            'sku' => ['Código interno', 'text', 30, 'ARR-001'],
            'codigo_barras' => ['Código de barras (opcional)', 'text', 50, ''],
            'nombre' => ['Nombre del producto', 'text', 150, 'Arroz de 1 kg'],
            'precio_venta' => ['Precio de venta (S/)', 'number', null, '4.50'],
            'stock_minimo' => ['Stock mínimo de alerta', 'number', null, '5'],
        ];
    @endphp

    <div class="row g-4">
        @if ($puedeEditar)
            <div class="col-12 col-xl-4">
                <section class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h2 class="card-title fw-bold">
                            {{ $producto ? 'Editar producto' : 'Nuevo producto' }}
                        </h2>
                    </div>

                    <div class="card-body">
                        @if ($categorias->isEmpty() || $unidades->isEmpty())
                            <div class="alert alert-warning">
                                Registra una
                                <a href="{{ route('catalogos.index', ['catalogo' => 'categorias']) }}">categoría activa</a>
                                y una
                                <a href="{{ route('catalogos.index', ['catalogo' => 'unidades']) }}">unidad activa</a>
                                para continuar.
                            </div>
                        @endif

                        <form method="POST" action="{{ $producto
                            ? route('productos.update', ['id' => $producto->id])
                            : route('productos.store') }}">
                            @csrf
                            @if ($producto)
                                @method('PUT')
                            @endif

                            @foreach ($campos as $campo => [$etiqueta, $tipo, $maximo, $ejemplo])
                                <div class="mb-3">
                                    <label for="{{ $campo }}" class="form-label">{{ $etiqueta }}</label>
                                    <input
                                        id="{{ $campo }}"
                                        name="{{ $campo }}"
                                        type="{{ $tipo }}"
                                        class="form-control @error($campo) is-invalid @enderror"
                                        value="{{ old($campo, $producto?->{$campo} ?? ($campo === 'stock_minimo' ? 0 : '')) }}"
                                        placeholder="{{ $ejemplo }}"
                                        @if ($maximo) maxlength="{{ $maximo }}" @endif
                                        @if ($campo === 'precio_venta') min="0.01" step="0.01" @endif
                                        @if ($campo === 'stock_minimo') min="0" step="1" @endif
                                        @if ($campo !== 'codigo_barras') required @endif
                                    >
                                    @error($campo)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            @foreach ([
                                'categoria_id' => ['Categoría', $categorias],
                                'unidad_id' => ['Unidad de venta', $unidades],
                            ] as $campo => [$etiqueta, $opciones])
                                <div class="mb-3">
                                    <label for="{{ $campo }}" class="form-label">{{ $etiqueta }}</label>
                                    <select id="{{ $campo }}" name="{{ $campo }}"
                                            class="form-select @error($campo) is-invalid @enderror" required>
                                        <option value="">Selecciona una opción</option>
                                        @foreach ($opciones as $opcion)
                                            <option value="{{ $opcion->id }}"
                                                @selected((string) old($campo, $producto?->{$campo}) === (string) $opcion->id)>
                                                {{ $opcion->nombre }}{{ $opcion->activo ? '' : ' (inactivo)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error($campo)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            @foreach ([
                                'control_vencimiento' => ['Controlar vencimiento', 0],
                                'activo' => ['Producto activo', 1],
                            ] as $campo => [$etiqueta, $valorInicial])
                                <input type="hidden" name="{{ $campo }}" value="0">
                                <div class="form-check mb-2">
                                    <input type="checkbox" id="{{ $campo }}" name="{{ $campo }}"
                                           class="form-check-input @error($campo) is-invalid @enderror"
                                           value="1"
                                           @checked((int) old($campo, $producto?->{$campo} ?? $valorInicial) === 1)>
                                    <label for="{{ $campo }}" class="form-check-label">{{ $etiqueta }}</label>
                                    @error($campo)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="d-flex gap-2 mt-4">
                                <button class="btn btn-primary" type="submit"
                                        @disabled($categorias->isEmpty() || $unidades->isEmpty())>
                                    {{ $producto ? 'Guardar cambios' : 'Registrar producto' }}
                                </button>

                                @if ($producto)
                                    <a class="btn btn-outline-secondary" href="{{ route('productos.index') }}">
                                        Cancelar
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        @endif

        <div class="{{ $puedeEditar ? 'col-12 col-xl-8' : 'col-12' }}">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <form method="GET" action="{{ route('productos.index') }}" class="d-flex gap-2">
                        <label for="buscar" class="visually-hidden">Buscar productos</label>
                        <input id="buscar" name="buscar" type="search" class="form-control"
                               maxlength="150" value="{{ $busqueda }}"
                               placeholder="Buscar por nombre, código o código de barras">
                        <button type="submit" class="btn btn-outline-primary">Buscar</button>
                        @if ($busqueda !== '')
                            <a class="btn btn-outline-secondary" href="{{ route('productos.index') }}">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Categoría</th>
                                <th scope="col">Unidad</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Estado</th>
                                @if ($puedeEditar)
                                    <th scope="col">Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($productos as $fila)
                                <tr>
                                    <td>{{ $fila->sku }}</td>
                                    <td>{{ $fila->nombre }}</td>
                                    <td>{{ $fila->categoria }}</td>
                                    <td>{{ $fila->unidad }}</td>
                                    <td>S/ {{ $fila->precio_venta }}</td>
                                    <td>
                                        <span class="badge {{ $fila->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $fila->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    @if ($puedeEditar)
                                        <td>
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="{{ route('productos.index', ['editar' => $fila->id, 'buscar' => $busqueda]) }}">
                                                Editar
                                            </a>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $puedeEditar ? 7 : 6 }}" class="text-center text-secondary py-4">
                                        {{ $busqueda === '' ? 'Todavía no hay productos registrados.' : 'No se encontraron productos.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($productos->hasPages())
                    <div class="card-footer">
                        {{ $productos->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection