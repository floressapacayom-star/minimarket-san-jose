@extends('layouts.app')
@section('title', 'Panel principal')
@section('page_title', 'Panel principal')

@section('content')
    <section class="welcome-card mb-4">
        <h2 class="fw-bold mb-1">{{ config('negocio.nombre') }}</h2>
        <p class="mb-0">{{ now('America/Lima')->format('d/m/Y') }}</p>
    </section>
    <div class="row g-3 mb-4">
        @foreach ($indicadores as $titulo => $valor)
            <div class="col-sm-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <p class="text-secondary mb-2">{{ $titulo }}</p>
                        <strong class="fs-4">{{ $valor }}</strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if ($rol !== 'ALMACENERO')
        <section class="card shadow-sm">
            <h2 class="card-header h5">Ventas recientes</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventas as $venta)
                            <tr>
                                <td><a href="{{ route('pos.ticket', $venta->id) }}">{{ $venta->folio }}</a></td>
                                <td>{{ $venta->cliente_nombre ?? 'Consumidor general' }}</td>
                                <td>S/ {{ $venta->total }}</td>
                                <td>{{ $venta->estado }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-secondary">Todavía no hay ventas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <a class="btn btn-primary" href="{{ route('inventario.index') }}">Consultar inventario</a>
    @endif
@endsection