@extends('layouts.app')
@section('title', 'Reporte de ventas')
@section('page_title', 'Reporte de ventas')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('ventas.reporte') }}" method="GET" class="card card-body mb-3 d-print-none">
        <div class="d-flex flex-wrap align-items-end gap-2">
            <label>Desde <input class="form-control" type="date" name="desde" value="{{ old('desde', $desde) }}"
                    required></label>
            <label>Hasta <input class="form-control" type="date" name="hasta" value="{{ old('hasta', $hasta) }}"
                    required></label>
            <label>Cajero de la venta
                <select class="form-select" name="cajero">
                    <option value="">Todos</option>
                    @foreach ($cajeros as $fila)
                        <option value="{{ $fila->id }}" @selected((string) $cajero === (string) $fila->id)>{{ $fila->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>Producto
                <select class="form-select" name="producto">
                    <option value="">Todos</option>
                    @foreach ($productos as $fila)
                        <option value="{{ $fila->id }}" @selected((string) $producto === (string) $fila->id)>{{ $fila->sku }} ·
                            {{ $fila->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label>Estado actual
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="CONFIRMADA" @selected($estado === 'CONFIRMADA')>Confirmada</option>
                    <option value="ANULADA" @selected($estado === 'ANULADA')>Anulada</option>
                </select>
            </label>
            <button class="btn btn-primary">Consultar</button>
            <button class="btn btn-outline-primary" type="button" onclick="window.print()">Imprimir</button>
            <a class="btn btn-outline-primary"
                href="{{ route('ventas.reporte', ['desde' => $desde, 'hasta' => $hasta, 'cajero' => $cajero, 'producto' => $producto, 'estado' => $estado, 'formato' => 'csv']) }}">Descargar
                CSV</a>
        </div>
    </form>

    <p class="text-secondary">Fechas de Perú. Cada reembolso se muestra en el día en que se registró. El neto es lo cobrado
        después de descuentos menos los reembolsos.</p>

    <p>Período {{ $desde }} al {{ $hasta }}. Gastos de caja de todo el período <strong>S/ {{ $gastos }}</strong>.</p>
    <p class="text-secondary">El margen referencial resta el costo neto al importe neto. El costo se recupera solo al
        reintegrar unidades. Los gastos de caja se muestran por separado.</p>
    <div class="card table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">Día</th>
                    <th scope="col">Ventas</th>
                    <th scope="col">Bruto</th>
                    <th scope="col">Descuentos</th>
                    <th scope="col">Cobrado</th>
                    <th scope="col">Reembolsos</th>
                    <th scope="col">Anulaciones</th>
                    <th scope="col">Neto</th>
                    <th scope="col">Costo neto</th>
                    <th scope="col">Margen</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dias as $dia)
                    <tr>
                        <td>{{ $dia->dia }}</td>
                        <td>{{ $dia->operaciones }}</td>
                        <td>S/ {{ $dia->bruto }}</td>
                        <td>S/ {{ $dia->descuentos }}</td>
                        <td>S/ {{ $dia->cobrado }}</td>
                        <td>S/ {{ $dia->reembolsado }}</td>
                        <td>{{ $dia->anulaciones }}</td>
                        <td>S/ {{ $dia->neto }}</td>
                        <td>S/ {{ $dia->costo_neto }}</td>
                        <td>S/ {{ $dia->margen }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">No hay ventas ni reembolsos en estas fechas.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="table-light fw-semibold">
                <tr>
                    <th scope="row">Total</th>
                    <td>{{ $totales->operaciones }}</td>
                    <td>S/ {{ $totales->bruto }}</td>
                    <td>S/ {{ $totales->descuentos }}</td>
                    <td>S/ {{ $totales->cobrado }}</td>
                    <td>S/ {{ $totales->reembolsado }}</td>
                    <td>{{ $totales->anulaciones }}</td>
                    <td>S/ {{ $totales->neto }}</td>
                    <td>S/ {{ $totales->costo_neto }}</td>
                    <td>S/ {{ $totales->margen }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection