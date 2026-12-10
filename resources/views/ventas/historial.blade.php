@extends('layouts.app')
@section('title', 'Historial de ventas')
@section('page_title', 'Historial de ventas')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <form action="{{ route('ventas.historial') }}" method="GET" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <label class="col-md-4">Folio
                <input class="form-control" name="folio" type="search" maxlength="30"
                    value="{{ old('folio', $filtros['folio'] ?? '') }}">
            </label>
            <label class="col-md-2">Desde
                <input class="form-control" name="desde" type="date" value="{{ old('desde', $filtros['desde'] ?? '') }}">
            </label>
            <label class="col-md-2">Hasta
                <input class="form-control" name="hasta" type="date" value="{{ old('hasta', $filtros['hasta'] ?? '') }}">
            </label>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary">Buscar</button>
                <a class="btn btn-outline-secondary" href="{{ route('ventas.historial') }}">Limpiar</a>
            </div>
        </div>
    </form>

    <section class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Folio</th>
                        <th scope="col">Fecha (Perú)</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Cajero</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Total</th>
                        <th scope="col">Medios de pago</th>
                        <th scope="col">Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ventas as $venta)
                        <tr>
                            <td>{{ $venta->folio }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($venta->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $venta->cliente_nombre ?? 'Consumidor general' }}</td>
                            <td>{{ $venta->cajero }}</td>
                            <td>{{ $venta->estado }}</td>
                            <td>S/ {{ $venta->total }}</td>
                            <td>
                                @forelse ($pagos->get($venta->id, []) as $pago)
                                    <div>{{ ucfirst(strtolower($pago->metodo)) }} · S/ {{ $pago->monto_aplicado }}</div>
                                @empty
                                    —
                                @endforelse
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('pos.ticket', $venta->id) }}">Ver
                                    ticket</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">No hay ventas para estos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ventas->hasPages())
            <div class="card-footer">{{ $ventas->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
@endsection