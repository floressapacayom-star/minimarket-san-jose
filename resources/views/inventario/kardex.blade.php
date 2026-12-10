@extends('layouts.app')
@section('title', 'Kardex')
@section('page_title', 'Kardex por lote')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('inventario.index', ['buscar' => $lote->sku]) }}">Volver a
        Inventario</a>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    @if (request()->attributes->get('rol_codigo') === 'ADMINISTRADOR')
        <section class="card card-body mb-3">
            <h2 class="h5">Ajustar lote {{ $lote->codigo }}</h2>
            <p>Saldo registrado <strong>{{ $lote->cantidad_disponible }}</strong></p>
            <form id="ajuste-lote" method="POST" action="{{ route('inventario.ajuste', $lote->id) }}"
                onsubmit="return confirm('¿Confirmar el ajuste de inventario?')">
                @csrf
                <input type="hidden" name="solicitud" value="{{ \Illuminate\Support\Str::uuid() }}">
                <input type="hidden" name="saldo_visto" value="{{ $lote->cantidad_disponible }}">
                <input type="hidden" name="ultimo_movimiento" value="{{ $lote->ultimo_movimiento }}">
                <div class="row g-2 align-items-end">
                    <label class="col-md-3">Tipo de ajuste
                        <select class="form-select" name="tipo" required>
                            <option value="CONTEO" @selected(old('tipo') === 'CONTEO')>Conteo físico</option>
                            <option value="MERMA" @selected(old('tipo') === 'MERMA')>Merma</option>
                        </select>
                    </label>
                    <label class="col-md-3"><span id="etiqueta-cantidad">Total contado en el lote</span>
                        <input class="form-control" name="cantidad" type="number" min="0" step="1" max="4294967295" required>
                    </label>
                    <label class="col-md-6">Motivo
                        <input class="form-control" name="motivo" maxlength="250" value="{{ old('motivo') }}" required>
                    </label>
                </div>
                <p class="small text-secondary mt-2">Para conteo, introduce el total que contaste. Para merma, introduce las
                    unidades que vas a retirar.</p>
                <p id="resultado-ajuste" class="fw-semibold" aria-live="polite"></p><button class="btn btn-primary">Registrar
                    ajuste</button>
            </form>
        </section>
    @endif

    <section class="card shadow-sm">
        <div class="card-header">
            <h2 class="h5 mb-2">{{ $lote->nombre }} · {{ $lote->codigo }}</h2>
            <p class="mb-0">Existencias del lote <strong>{{ $lote->cantidad_disponible }}</strong></p>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Fecha (Perú)</th>
                        <th scope="col">Movimiento</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Saldo posterior</th>
                        <th scope="col">Operador</th>
                        <th scope="col">Referencia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimientos as $movimiento)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($movimiento->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $movimiento->tipo === 'COMPRA' ? 'Entrada por compra' : ($movimiento->tipo === 'VENTA' ? 'Salida por venta' : $movimiento->tipo) }}
                            </td>
                            <td>{{ $movimiento->cantidad_delta > 0 ? '+' : '' }}{{ $movimiento->cantidad_delta }}</td>
                            <td>{{ $movimiento->saldo_posterior }}</td>
                            <td>{{ $movimiento->operador }}</td>
                            <td>
                                @if ($movimiento->compra_id)
                                    <a href="{{ route('compras.show', $movimiento->compra_id) }}">{{ $movimiento->referencia }}</a>
                                @elseif ($movimiento->tipo_ajuste)
                                    {{ match ($movimiento->tipo_ajuste) { 'MERMA' => 'Merma', 'INICIAL' => 'Inventario inicial', default => 'Conteo físico'} }}
                                    · {{ $movimiento->motivo_ajuste }}
                                @elseif ($movimiento->folio_devolucion)
                                    Devolución de {{ $movimiento->folio_devolucion }}
                                @elseif ($movimiento->venta_id)
                                    {{ $movimiento->folio }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No hay movimientos para este lote.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($movimientos->hasPages())
            <div class="card-footer">{{ $movimientos->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
    @push('scripts')
        <script>
            const ajuste = document.getElementById('ajuste-lote');
            if (ajuste) {
                const tipo = ajuste.elements.tipo;
                const cantidad = ajuste.elements.cantidad;
                const saldo = Number(ajuste.elements.saldo_visto.value);
                const etiqueta = document.getElementById('etiqueta-cantidad');
                const resultado = document.getElementById('resultado-ajuste');

                function mostrarAjuste() {
                    const esMerma = tipo.value === 'MERMA';
                    etiqueta.textContent = esMerma ? 'Unidades a retirar' : 'Total contado en el lote';
                    cantidad.min = esMerma ? 1 : 0;
                    cantidad.max = esMerma ? saldo : 4294967295;
                    if (cantidad.value === '') {
                        resultado.textContent = '';
                        return;
                    }
                    const unidades = Number(cantidad.value);
                    const nuevo = esMerma ? saldo - unidades : unidades;
                    const diferencia = nuevo - saldo;
                    if (!Number.isInteger(unidades) || unidades < Number(cantidad.min) ||
                        unidades > Number(cantidad.max) || diferencia < -2147483648 || diferencia > 2147483647) {
                        resultado.textContent = 'La cantidad está fuera del rango permitido.';
                    } else if (diferencia === 0) {
                        resultado.textContent = 'El conteo coincide con el saldo. No hace falta registrar un ajuste.';
                    } else {
                        const signo = diferencia > 0 ? '+' : '';
                        resultado.textContent = `Saldo final: ${nuevo} · Movimiento en Kardex: ${signo}${diferencia}`;
                    }
                }

                tipo.addEventListener('change', () => {
                    cantidad.value = '';
                    mostrarAjuste();
                });
                cantidad.addEventListener('input', mostrarAjuste);
                mostrarAjuste();
            }
        </script>
    @endpush
@endsection