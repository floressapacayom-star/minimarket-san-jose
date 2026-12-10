@extends('layouts.app')
@section('title', 'Caja')
@section('page_title', 'Caja y arqueo')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (! $esAdmin && ! $tieneAbierta)
    <section class="card card-body mb-3">
        <h2 class="h5">Abrir caja</h2>
        @forelse ($cajas as $caja)
            <form method="POST" action="{{ route('caja.abrir', $caja->id) }}" class="d-flex flex-wrap gap-2 align-items-end mb-2">
                @csrf
                <label for="fondo-{{ $caja->id }}">Fondo inicial en soles · {{ $caja->nombre }}
                    <input id="fondo-{{ $caja->id }}" name="fondo" type="number" min="0" max="9999999999.99"
                           step="0.01" value="{{ old('fondo') }}" class="form-control" required>
                </label>
                <button class="btn btn-primary">Abrir {{ $caja->nombre }}</button>
            </form>
        @empty
            <p class="mb-0">No hay cajas disponibles.</p>
        @endforelse
    </section>
@endif

@forelse ($sesiones as $sesion)
    <section class="card mb-3">
        <div class="card-body">
            <h2 class="h5">{{ $sesion->caja }} · Sesión {{ $sesion->id }}</h2>
            <p>{{ $sesion->operador }} · {{ $sesion->estado }} · Apertura {{ \Illuminate\Support\Carbon::parse($sesion->apertura_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}</p>
            <p>Fondo inicial <strong>S/ {{ $sesion->fondo_inicial }}</strong> ·
                Efectivo esperado <strong>S/ {{ $sesion->efectivo_esperado ?? $sesion->saldo_actual }}</strong></p>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span>Gastos en efectivo <strong>S/ {{ $sesion->total_gastos }}</strong></span>
                @if ($esAdmin)
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('caja.gastos', $sesion->id) }}">
                        {{ $sesion->estado === 'ABIERTA' ? 'Registrar o ver gastos' : 'Ver gastos' }}
                    </a>
                @endif
            </div>

            <p>Reembolsos en efectivo <strong>S/ {{ $sesion->total_reembolsado }}</strong></p>
            <h3 class="h6">Cobros originales de ventas</h3>
            <dl class="row g-2 mb-3">
                @foreach ([
                    'Efectivo' => $sesion->efectivo,
                    'Tarjeta' => $sesion->tarjeta,
                    'Transferencia' => $sesion->transferencia,
                    'Total cobrado' => $sesion->total_cobrado,
                ] as $medio => $importe)
                    <div class="col-6 col-lg-3">
                        <div class="border rounded p-2 h-100">
                            <dt>{{ $medio }}</dt>
                            <dd class="mb-0">S/ {{ $importe ?? '0.00' }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>

            @if ($sesion->estado === 'ABIERTA')
                <form method="POST" action="{{ route('caja.cerrar', $sesion->id) }}"
                      class="d-flex flex-wrap gap-2 align-items-end" onsubmit="return confirm('¿Confirmar el cierre de esta sesión?')">
                    @csrf
                    <label>Efectivo contado en soles
                        <input class="form-control" name="declarado" type="number" min="0"
                               max="9999999999.99" step="0.01" required>
                    </label>
                    <label>Observación (opcional)
                        <input class="form-control" name="observacion" maxlength="250">
                    </label>
                    <button class="btn btn-primary">Cerrar y guardar arqueo</button>
                </form>
            @else
                <p class="mb-1">Efectivo declarado <strong>S/ {{ $sesion->efectivo_declarado }}</strong> ·
                    Diferencia <strong>S/ {{ $sesion->diferencia }}</strong></p>
                <p class="mb-1">Cierre {{ \Illuminate\Support\Carbon::parse($sesion->cierre_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}</p>
                @if ($sesion->observacion)
                    <p class="mb-0">{{ $sesion->observacion }}</p>
                @endif
            @endif
        </div>
    </section>
@empty
    <p class="text-secondary">Todavía no hay sesiones de caja.</p>
@endforelse
{{ $sesiones->links('pagination::bootstrap-5') }}
@endsection
