@extends('layouts.app')
@section('title', 'Valorización')
@section('page_title', 'Valorización de inventario')

@section('content')
    @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form class="d-flex gap-2 mb-3 d-print-none" method="GET" action="{{ route('inventario.valorizacion') }}">
        <label class="visually-hidden" for="buscar">Producto o lote</label>
        <input id="buscar" class="form-control" name="buscar" maxlength="100" value="{{ $buscar }}"
            placeholder="Producto, SKU o lote">
        <button class="btn btn-primary">Buscar</button>
        <button class="btn btn-outline-primary" type="button" onclick="window.print()">Imprimir página</button>
    </form>
    <p>Valor del stock físico que coincide con la búsqueda <strong>S/
            {{ number_format((float) $total, 2, '.', ',') }}</strong></p>
    <div class="card table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Lote</th>
                    <th>Unidades</th>
                    <th>Costo unitario</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lotes as $lote)
                    <tr>
                        <td>{{ $lote->sku }} · {{ $lote->nombre }}</td>
                        <td><a href="{{ route('inventario.kardex', $lote->id) }}">{{ $lote->codigo }}</a></td>
                        <td>{{ $lote->cantidad_disponible }}</td>
                        <td>S/ {{ number_format((float) $lote->costo_unitario, 2, '.', ',') }}</td>
                        <td>S/ {{ number_format((float) $lote->valor, 2, '.', ',') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No hay lotes con saldo para esta búsqueda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-print-none">
        {{ $lotes->links('pagination::bootstrap-5') }}
    </div>
@endsection