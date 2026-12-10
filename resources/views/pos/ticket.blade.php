@extends('layouts.app')
@section('title', 'Ticket')
@section('page_title', 'Ticket de venta')

@section('content')
    <div class="d-flex gap-2 mb-3 d-print-none">
        <a class="btn btn-outline-primary" href="{{ route($esAdmin ? 'caja.index' : 'pos.index') }}">
            {{ $esAdmin ? 'Volver a Caja' : 'Nueva venta' }}
        </a>
        @if ($esAdmin)
            <a class="btn btn-outline-danger" href="{{ route('ventas.devolucion', $venta->id) }}">Devoluciones</a>
        @endif
        <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir ticket</button>
    </div>
    <section class="card card-body">
        <h2 class="h5">{{ config('negocio.nombre') }} · {{ $venta->folio }}</h2>
        @if (config('negocio.direccion'))
        <p>{{ config('negocio.direccion') }}</p> @endif
        <p>Ticket interno · {{ $venta->cliente_nombre ?? 'Consumidor general' }}</p>
        <p>{{ \Illuminate\Support\Carbon::parse($venta->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}
            · Cajero {{ $venta->cajero }} · {{ $venta->estado }}</p>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Importe</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lineas as $linea)
                        <tr>
                            <td>{{ $linea->sku_historico }} · {{ $linea->nombre_historico }}</td>
                            <td>{{ $linea->cantidad }}</td>
                            <td>S/ {{ $linea->precio_unitario }}</td>
                            <td>S/ {{ $linea->importe }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($venta->descuento_total > 0)
            <p>Subtotal S/ {{ $venta->subtotal }} · Descuento S/ {{ $venta->descuento_total }}</p>
        @endif
        <p><strong>Total S/ {{ $venta->total }}</strong></p>
        @foreach ($pagos as $pago)
            <p class="mb-1">
                {{ ucfirst(strtolower($pago->metodo)) }} · Aplicado S/ {{ $pago->monto_aplicado }}
                @if ($pago->metodo === 'EFECTIVO')
                    · Recibido S/ {{ $pago->monto_recibido }} · Vuelto S/ {{ $pago->vuelto }}
                @elseif ($pago->referencia)
                    · Referencia {{ $pago->referencia }}
                @endif
            </p>
        @endforeach
        @if (config('negocio.pie_ticket'))
        <p class="mt-3 mb-0">{{ config('negocio.pie_ticket') }}</p> @endif
    </section>
@endsection