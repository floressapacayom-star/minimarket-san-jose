@extends('layouts.app')
@section('page_title', 'Compras')
@section('content')
    <a class="btn btn-primary mb-3" href="{{ route('compras.create') }}">Nueva compra</a>
    <div class="card table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Referencia</th>
                    <th>Proveedor</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($compras as $compra)
                    <tr>
                        <td>{{ $compra->referencia }}</td>
                        <td>{{ $compra->razon_social }}</td>
                        <td>S/ {{ $compra->total }}</td>
                        <td>{{ $compra->estado }}</td>
                        <td><a href="{{ route('compras.show', $compra->id) }}">Abrir</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Todavía no hay compras.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $compras->links('pagination::bootstrap-5') }}
@endsection