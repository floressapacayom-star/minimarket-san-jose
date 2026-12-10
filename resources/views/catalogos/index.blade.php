@extends('layouts.app')

@section('title', $titulo)
@section('page_title', $titulo)

@section('content')
    @php
        $idEdicion = (string) old('registro_id', request()->query('editar', ''));
        $registroEdicion = $registros->first(
            fn ($registro) => (string) $registro->id === $idEdicion
        );
        $maxCodigo = $catalogo === 'categorias' ? 20 : 12;
        $maxNombre = $catalogo === 'categorias' ? 80 : 60;
    @endphp

    <nav class="nav nav-pills gap-2 mb-4" aria-label="Catálogos">
        <a class="nav-link {{ $catalogo === 'categorias' ? 'active' : '' }}"
           href="{{ route('catalogos.index', ['catalogo' => 'categorias']) }}">
            Categorías
        </a>
        <a class="nav-link {{ $catalogo === 'unidades' ? 'active' : '' }}"
           href="{{ route('catalogos.index', ['catalogo' => 'unidades']) }}">
            Unidades de venta
        </a>
    </nav>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3">
                    <h2 class="card-title fw-bold">
                        {{ $registroEdicion ? 'Editar registro' : 'Nuevo registro' }}
                    </h2>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ $registroEdicion
                        ? route('catalogos.update', ['catalogo' => $catalogo, 'id' => $registroEdicion->id])
                        : route('catalogos.store', ['catalogo' => $catalogo]) }}">
                        @csrf

                        @if ($registroEdicion)
                            @method('PUT')
                            <input type="hidden" name="registro_id" value="{{ $registroEdicion->id }}">
                        @endif

                        <div class="mb-3">
                            <label for="codigo" class="form-label">Código</label>
                            <input id="codigo" name="codigo"
                                   class="form-control @error('codigo') is-invalid @enderror"
                                   maxlength="{{ $maxCodigo }}"
                                   value="{{ old('codigo', $registroEdicion?->codigo) }}"
                                   placeholder="{{ $catalogo === 'categorias' ? 'ABAR' : 'BOL' }}"
                                   required>
                            @error('codigo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input id="nombre" name="nombre"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   maxlength="{{ $maxNombre }}"
                                   value="{{ old('nombre', $registroEdicion?->nombre) }}"
                                   placeholder="{{ $catalogo === 'categorias' ? 'Abarrotes' : 'Bolsa' }}"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="activo" class="form-label">Estado</label>
                            <select id="activo" name="activo"
                                    class="form-select @error('activo') is-invalid @enderror">
                                <option value="1" @selected((int) old('activo', $registroEdicion?->activo ?? 1) === 1)>
                                    Activo
                                </option>
                                <option value="0" @selected((int) old('activo', $registroEdicion?->activo ?? 1) === 0)>
                                    Inactivo
                                </option>
                            </select>
                            @error('activo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{ $registroEdicion ? 'Guardar cambios' : 'Registrar' }}
                        </button>

                        @if ($registroEdicion)
                            <a class="btn btn-outline-secondary"
                               href="{{ route('catalogos.index', ['catalogo' => $catalogo]) }}">
                                Cancelar
                            </a>
                        @endif
                    </form>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-8">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3">
                    <h2 class="card-title fw-bold">Registros</h2>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Estado</th>
                                <th scope="col"><span class="visually-hidden">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($registros as $registro)
                                <tr>
                                    <td>{{ $registro->codigo }}</td>
                                    <td>{{ $registro->nombre }}</td>
                                    <td>
                                        <span class="badge {{ $registro->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $registro->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="{{ route('catalogos.index', ['catalogo' => $catalogo, 'editar' => $registro->id]) }}">
                                            Editar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Todavía no hay registros en este catálogo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection