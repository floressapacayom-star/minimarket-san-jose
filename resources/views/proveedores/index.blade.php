@extends('layouts.app')

@section('title', 'Proveedores')
@section('page_title', 'Proveedores')

@section('content')
    <div class="row g-4">
        @if ($puedeEditar)
            <div class="col-12 col-xl-4">
                <section class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h2 class="card-title fw-bold">
                            {{ $proveedor ? 'Editar proveedor' : 'Nuevo proveedor' }}
                        </h2>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ $proveedor
                            ? route('proveedores.update', ['id' => $proveedor->id])
                            : route('proveedores.store') }}">
                            @csrf

                            @if ($proveedor)
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label for="tipo_documento" class="form-label">Tipo de documento</label>
                                <select id="tipo_documento" name="tipo_documento"
                                        class="form-select @error('tipo_documento') is-invalid @enderror" required>
                                    @foreach (['RUC' => 'RUC', 'DNI' => 'DNI', 'OTRO' => 'Otro'] as $valor => $texto)
                                        <option value="{{ $valor }}"
                                            @selected(old('tipo_documento', $proveedor?->tipo_documento ?? 'RUC') === $valor)>
                                            {{ $texto }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tipo_documento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @foreach ([
                                'numero_documento' => ['Número de documento', 'text', 20, true],
                                'razon_social' => ['Razón social o nombre', 'text', 150, true],
                                'telefono' => ['Teléfono (opcional)', 'tel', 30, false],
                                'email' => ['Correo electrónico (opcional)', 'email', 150, false],
                                'direccion' => ['Dirección (opcional)', 'text', 200, false],
                            ] as $campo => [$etiqueta, $tipo, $maximo, $obligatorio])
                                <div class="mb-3">
                                    <label for="{{ $campo }}" class="form-label">{{ $etiqueta }}</label>
                                    <input id="{{ $campo }}" name="{{ $campo }}" type="{{ $tipo }}"
                                           class="form-control @error($campo) is-invalid @enderror"
                                           maxlength="{{ $maximo }}"
                                           value="{{ old($campo, $proveedor?->{$campo}) }}"
                                           @if ($obligatorio) required @endif>
                                    @error($campo)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="mb-3">
                                <label for="activo" class="form-label">Estado</label>
                                <select id="activo" name="activo"
                                        class="form-select @error('activo') is-invalid @enderror" required>
                                    <option value="1" @selected((int) old('activo', $proveedor?->activo ?? 1) === 1)>
                                        Activo
                                    </option>
                                    <option value="0" @selected((int) old('activo', $proveedor?->activo ?? 1) === 0)>
                                        Inactivo
                                    </option>
                                </select>
                                @error('activo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button class="btn btn-primary" type="submit">
                                {{ $proveedor ? 'Guardar cambios' : 'Registrar proveedor' }}
                            </button>

                            @if ($proveedor)
                                <a class="btn btn-outline-secondary" href="{{ route('proveedores.index') }}">
                                    Cancelar
                                </a>
                            @endif
                        </form>
                    </div>
                </section>
            </div>
        @endif

        <div class="{{ $puedeEditar ? 'col-12 col-xl-8' : 'col-12' }}">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <form action="{{ route('proveedores.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                        <label for="buscar" class="visually-hidden">Buscar proveedor</label>
                        <input id="buscar" name="buscar" type="search" maxlength="150"
                               class="form-control flex-grow-1 w-auto" value="{{ $busqueda }}"
                               placeholder="Buscar por nombre o documento">

                        <button class="btn btn-outline-primary" type="submit">Buscar</button>

                        @if ($busqueda !== '')
                            <a class="btn btn-outline-secondary" href="{{ route('proveedores.index') }}">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Documento</th>
                                <th scope="col">Proveedor</th>
                                <th scope="col">Contacto</th>
                                <th scope="col">Estado</th>
                                @if ($puedeEditar)
                                    <th scope="col">Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($proveedores as $fila)
                                <tr>
                                    <td>{{ $fila->tipo_documento }} {{ $fila->numero_documento }}</td>
                                    <td>
                                        {{ $fila->razon_social }}
                                        @if ($fila->direccion)
                                            <div class="text-secondary small">{{ $fila->direccion }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $fila->telefono ?? '—' }}</div>
                                        @if ($fila->email)
                                            <div class="text-secondary small">{{ $fila->email }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $fila->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $fila->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    @if ($puedeEditar)
                                        <td>
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="{{ route('proveedores.index', ['editar' => $fila->id, 'buscar' => $busqueda]) }}">
                                                Editar
                                            </a>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $puedeEditar ? 5 : 4 }}" class="text-center text-secondary py-4">
                                        {{ $busqueda === '' ? 'Todavía no hay proveedores registrados.' : 'No se encontraron proveedores.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($proveedores->hasPages())
                    <div class="card-footer">
                        {{ $proveedores->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection