@extends('layouts.app')
@section('title', 'Inventario')
@section('page_title', 'Inventario por producto y lote')

@section('content')
    <form method="GET" action="{{ route('inventario.index') }}" class="d-flex gap-2 mb-3">
        <label for="buscar" class="visually-hidden">Buscar producto</label>
        <input id="buscar" name="buscar" class="form-control" type="search" maxlength="150" value="{{ $buscar }}"
            placeholder="Buscar por nombre o código">
        <button class="btn btn-primary">Buscar</button>
        <a class="btn btn-outline-secondary" href="{{ route('inventario.index') }}">Limpiar</a>
    </form>
    @error('buscar')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    @forelse ($productos as $producto)
        <section class="card shadow-sm mb-3">
            <div class="card-header">
                <h2 class="h5 mb-2">{{ $producto->nombre }} <small class="text-secondary">{{ $producto->sku }}</small></h2>
                <span class="me-3">Stock físico <strong>{{ $producto->fisico }}</strong></span>
                <span class="me-3">Stock vendible <strong>{{ $producto->vendible }}</strong></span>
                <span class="me-3">Mínimo <strong>{{ $producto->stock_minimo }}</strong></span>
                @if (!$producto->activo)
                    <span class="badge text-bg-secondary">Inactivo</span>
                @elseif ($producto->vendible <= $producto->stock_minimo)
                    <span class="badge text-bg-warning">Stock bajo</span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Lote</th>
                            <th scope="col">Disponible</th>
                            <th scope="col">Vencimiento</th>
                            <th scope="col">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lotes->get($producto->id, []) as $lote)
                            <tr>
                                <td>{{ $lote->codigo }}</td>
                                <td>{{ $lote->cantidad_disponible }}</td>
                                <td>
                                    {{ $lote->vencimiento ?? 'Sin fecha' }}
                                    @if ($lote->cantidad_disponible > 0 && $lote->vencimiento !== null)
                                        @if ($lote->vencimiento < $hoy)
                                            <span class="badge text-bg-danger">Vencido</span>
                                        @elseif ($lote->vencimiento <= $limite)
                                            <span class="badge text-bg-warning">Vence en 30 días o menos</span>
                                        @endif
                                    @endif
                                </td>
                                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('inventario.kardex', $lote->id) }}">Ver
                                        Kardex</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-secondary">Este producto aún no tiene lotes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="alert alert-info">No se encontraron productos.</div>
    @endforelse
    {{ $productos->links('pagination::bootstrap-5') }}
@endsection