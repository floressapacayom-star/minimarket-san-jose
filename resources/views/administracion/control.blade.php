@extends('layouts.app')
@section('title', 'Control administrativo')
@section('page_title', 'Control administrativo')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <form class="card card-body h-100" method="POST" action="{{ route('administracion.autorizar') }}">
                @csrf
                <h2 class="h5">Autorizar descuento</h2>
                <p class="small text-secondary">Autoriza un descuento fijo para una línea de venta. El cajero puede usarlo
                    una vez en los próximos 30 minutos.</p>
                <label class="mb-2">Cajero
                    <select class="form-select" name="cajero_id" required>
                        <option value="">Elige un cajero</option>
                        @foreach ($cajeros as $cajero)
                            <option value="{{ $cajero->id }}" @selected((string) old('cajero_id') === (string) $cajero->id)>
                                {{ $cajero->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="mb-2">Producto
                    <select class="form-select" name="producto_id" required>
                        <option value="">Elige un producto</option>
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}" @selected((string) old('producto_id') === (string) $producto->id)>
                                {{ $producto->sku }} · {{ $producto->nombre }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="mb-2">Descuento en soles
                    <input class="form-control" name="importe" type="number" step="0.01" min="0.01" max="9999999999.99"
                        value="{{ old('importe') }}" required>
                </label>
                <label class="mb-3">Motivo
                    <input class="form-control" name="motivo" maxlength="250" value="{{ old('motivo') }}" required>
                </label>
                <div><button class="btn btn-primary">Autorizar</button></div>
            </form>
        </div>
        <div class="col-lg-6">
            <form class="card card-body h-100" method="POST" action="{{ route('administracion.configurar') }}">
                @csrf
                <h2 class="h5">Datos del negocio</h2>
                <label class="mb-2">Nombre comercial
                    <input class="form-control" name="nombre" maxlength="100"
                        value="{{ old('nombre', config('negocio.nombre')) }}" required>
                </label>
                <label class="mb-2">Dirección
                    <input class="form-control" name="direccion" maxlength="200"
                        value="{{ old('direccion', config('negocio.direccion')) }}">
                </label>
                <label class="mb-3">Mensaje del ticket
                    <input class="form-control" name="pie_ticket" maxlength="250"
                        value="{{ old('pie_ticket', config('negocio.pie_ticket')) }}">
                </label>
                <div><button class="btn btn-primary">Guardar datos</button></div>
            </form>
        </div>
    </div>

    <section class="card mb-4">
        <h2 class="card-header h5">Autorizaciones recientes</h2>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Cajero</th>
                        <th>Producto</th>
                        <th>Importe</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($autorizaciones as $fila)
                        <tr>
                            <td>{{ $fila->name }}</td>
                            <td>{{ $fila->nombre }}</td>
                            <td>S/ {{ $fila->importe }}</td>
                            <td>{{ $fila->motivo }}</td>
                            <td>{{ $fila->detalle_venta_id ? 'Usada' : ($fila->expira_at > now('UTC')->toDateTimeString() ? 'Disponible' : 'Vencida') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Todavía no hay autorizaciones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="card">
        <h2 class="card-header h5">Bitácora de operaciones</h2>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Fecha (Perú)</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Referencia interna</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auditoria as $fila)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($fila->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $fila->name }}</td>
                            <td>{{ $fila->accion }}</td>
                            <td>{{ $fila->entidad }} {{ $fila->entidad_id ?: '' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">La bitácora comienza con las operaciones nuevas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($auditoria->hasPages())
        <div class="card-footer">{{ $auditoria->links('pagination::bootstrap-5') }}</div> @endif
    </section>
@endsection