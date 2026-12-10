@extends('layouts.app')
@section('title', 'Devoluciones')
@section('page_title', 'Devoluciones de venta')

@section('content')
<a href="{{ route('pos.ticket', $venta->id) }}" class="btn btn-outline-secondary mb-3">Volver al ticket</a>
<h2 class="h5">Venta {{ $venta->folio }}</h2>
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if ($venta->estado === 'CONFIRMADA' && $cajas->isNotEmpty() && $lineas->contains(fn ($linea) => $linea->cantidad > $linea->devueltas))
    <form method="POST" action="{{ route('ventas.devolucion.store', $venta->id) }}" class="card card-body mb-3"
          onsubmit="return confirm('¿Registrar el reembolso en efectivo?')">
        @csrf
        <input type="hidden" name="solicitud" value="{{ old('solicitud', $solicitud) }}">
        <label class="mb-3">Caja abierta que entrega el efectivo
            <select name="caja" class="form-select" required>
                @foreach ($cajas as $caja)
                    <option value="{{ $caja->id }}" @selected((string) old('caja') === (string) $caja->id)>{{ $caja->nombre }} · Sesión {{ $caja->id }}</option>
                @endforeach
            </select>
        </label>
        @foreach ($lineas as $linea)
            @if ($linea->cantidad > $linea->devueltas)
                <div class="row g-2 align-items-end border-bottom mb-2 pb-2">
                    <div class="col-md-5">{{ $linea->nombre_historico }} · Lote {{ $linea->codigo }}
                        <div class="small">Pendientes {{ $linea->cantidad - $linea->devueltas }} · Importe original del lote S/ {{ $linea->importe_asignado }} por {{ $linea->cantidad }} unidad(es)</div>
                    </div>
                    <label class="col-md-3">Unidades que devuelve
                        <input class="form-control" type="number" name="lineas[{{ $linea->id }}][cantidad]" min="0"
                               max="{{ $linea->cantidad - $linea->devueltas }}" value="{{ old('lineas.'.$linea->id.'.cantidad', 0) }}" required>
                    </label>
                    <label class="col-md-4">Destino
                        <select class="form-select" name="lineas[{{ $linea->id }}][destino]">
                            <option value="REINTEGRAR" @selected(old('lineas.'.$linea->id.'.destino') !== 'MERMA')>Reintegrar al lote (apto)</option>
                            <option value="MERMA" @selected(old('lineas.'.$linea->id.'.destino') === 'MERMA')>Merma (no apto)</option>
                        </select>
                    </label>
                </div>
            @endif
        @endforeach
        @if ($historial->total() === 0)
            <label class="mb-2">
                <input class="form-check-input" type="checkbox" name="anular" value="1" @checked(old('anular'))>
                Anular la venta completa
            </label>
            <p class="small text-secondary">Para anular, indica todas las unidades vendidas y el destino de cada lote. La venta quedará como ANULADA.</p>
        @endif
        <label class="mb-2">Motivo
            <input class="form-control" name="motivo" maxlength="250" value="{{ old('motivo') }}" required>
        </label>
        <label class="mb-3">
            <input class="form-check-input" type="checkbox" name="efectivo_aceptado" value="1" required>
            El cliente acepta el reembolso en efectivo.
        </label>
        <div><button class="btn btn-primary">Registrar devolución</button></div>
    </form>
@elseif ($cajas->isEmpty())
    <p class="alert alert-info">Abre una sesión de caja para registrar devoluciones.</p>
@else
    <p class="alert alert-info">Esta venta no tiene unidades disponibles para devolver.</p>
@endif

<h2 class="h5">Devoluciones registradas</h2>
<div class="card table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Número</th><th>Tipo</th><th>Motivo</th><th>Sesión</th><th>Reembolso</th></tr></thead>
        <tbody>
        @forelse ($historial as $fila)
            <tr><td>{{ $fila->id }}</td><td>{{ $fila->tipo === 'ANULACION' ? 'Anulación' : 'Devolución' }}</td><td>{{ $fila->motivo }}</td><td>{{ $fila->sesion_caja_id }}</td><td>S/ {{ $fila->total }}</td></tr>
        @empty
            <tr><td colspan="5">Todavía no hay devoluciones.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $historial->links('pagination::bootstrap-5') }}
@endsection
