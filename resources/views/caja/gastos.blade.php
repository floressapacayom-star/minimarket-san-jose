@extends('layouts.app')
@section('title', 'Gastos de caja')
@section('page_title', 'Gastos de caja')

@section('content')
<a class="btn btn-outline-secondary mb-3" href="{{ route('caja.index') }}">Volver a Caja y arqueo</a>
<h2 class="h5">{{ $sesion->caja }} · Sesión {{ $sesion->id }} · {{ $sesion->estado }}</h2>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if ($sesion->estado === 'ABIERTA')
    <form class="card card-body mb-3" action="{{ route('caja.gastos.store', $sesion->id) }}" method="POST">
        @csrf
        <input type="hidden" name="solicitud" value="{{ old('solicitud', $solicitud) }}">
        <div class="row g-2 align-items-end">
            <label class="col-md-6">Concepto
                <input class="form-control" name="concepto" value="{{ old('concepto') }}" maxlength="200" required>
            </label>
            <label class="col-md-3">Importe en efectivo (S/)
                <input class="form-control" type="number" name="importe" value="{{ old('importe') }}"
                       step="0.01" min="0.01" max="9999999999.99" required>
            </label>
            <div class="col-md-3"><button class="btn btn-primary">Registrar gasto</button></div>
        </div>
    </form>
@endif

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th scope="col">Fecha (Perú)</th><th scope="col">Concepto</th><th scope="col">Responsable</th><th scope="col">Importe</th></tr></thead>
        <tbody>
            @forelse ($gastos as $gasto)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($gasto->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}</td>
                    <td>{{ $gasto->concepto }}</td><td>{{ $gasto->operador }}</td><td>S/ {{ $gasto->importe }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4">Esta sesión todavía no tiene gastos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $gastos->links('pagination::bootstrap-5') }}
@endsection
