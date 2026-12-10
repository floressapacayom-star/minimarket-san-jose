@extends('layouts.app')
@section('page_title', $compra ? 'Compra ' . $compra->referencia : 'Nueva compra')
@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('compras.index') }}">Volver a Compras</a>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if ($compra)
        <p>Estado: <strong>{{ $compra->estado }}</strong> · Total: <strong>S/ {{ $compra->total }}</strong></p>
    @endif
    @if (!$compra || $compra->estado === 'BORRADOR')
        @php
            $filas = old('lineas', $lineas->map(fn($fila) => (array) $fila)->all());
            $filas = is_array($filas) && $filas ? array_values($filas) : [[]];
        @endphp
        <form class="card card-body mb-3" method="POST"
            action="{{ $compra ? route('compras.update', $compra->id) : route('compras.store') }}">
            @csrf
            @if ($compra)
                @method('PUT')
            @endif
            <label class="mb-2">Proveedor
                <select class="form-select" name="proveedor_id" required>
                    <option value="">Selecciona un proveedor</option>
                    @foreach ($proveedores as $proveedor)
                        <option value="{{ $proveedor->id }}" @selected((string) old('proveedor_id', $compra?->proveedor_id) === (string) $proveedor->id)>
                            {{ $proveedor->razon_social }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label class="mb-2">Referencia de compra
                <input class="form-control" name="referencia" maxlength="50"
                    value="{{ old('referencia', $compra?->referencia) }}" required>
            </label>
            <label class="mb-3">Observación (opcional)
                <input class="form-control" name="observacion" maxlength="250"
                    value="{{ old('observacion', $compra?->observacion) }}">
            </label>
            <div id="lineas-compra">
                @foreach ($filas as $i => $fila)
                    <div class="row g-2 mb-3 align-items-end" data-linea>
                        <label class="col-md-5">Producto
                            <select class="form-select" name="lineas[{{ $i }}][producto_id]" required>
                                <option value="">Selecciona un producto</option>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}" @selected((string) ($fila['producto_id'] ?? '') === (string) $producto->id)>
                                        {{ $producto->sku }} · {{ $producto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="col-md-2">Cantidad
                            <input class="form-control" name="lineas[{{ $i }}][cantidad]" type="number" min="1" max="100000"
                                value="{{ $fila['cantidad'] ?? 1 }}" required>
                        </label>
                        <label class="col-md-3">Costo unitario (S/)
                            <input class="form-control" name="lineas[{{ $i }}][costo_unitario]" type="number" min="0.0001"
                                step="0.0001" value="{{ $fila['costo_unitario'] ?? '' }}" required>
                        </label>
                        <div class="col-md-2"><button class="btn btn-outline-danger" type="button" data-quitar>Quitar</button></div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" type="button" id="agregar-linea">Agregar producto</button>
                <button class="btn btn-primary">Guardar borrador</button>
            </div>
        </form>
        @push('scripts')
            <script>
                const lista = document.querySelector('#lineas-compra');
                const plantilla = lista.firstElementChild.cloneNode(true);
                let siguiente = lista.children.length;
                document.querySelector('#agregar-linea').addEventListener('click', () => {
                    if (lista.children.length >= 30) return;
                    const fila = plantilla.cloneNode(true);
                    fila.querySelectorAll('[name]').forEach(campo => {
                        campo.name = campo.name.replace(/\[\d+\]/, '[' + siguiente + ']');
                        campo.value = campo.name.endsWith('[cantidad]') ? '1' : '';
                    });
                    siguiente++;
                    lista.append(fila);
                });
                lista.addEventListener('click', evento => {
                    const boton = evento.target.closest('[data-quitar]');
                    if (boton && lista.children.length > 1) boton.closest('[data-linea]').remove();
                });
            </script>
        @endpush
    @endif
    @if ($compra?->estado === 'BORRADOR')
        <form class="card card-body mb-3" method="POST" action="{{ route('compras.recibir', $compra->id) }}">
            @csrf
            <input type="hidden" name="solicitud" value="{{ old('solicitud', $solicitud) }}">
            <h2 class="h5">Recibir mercadería</h2>
            <p>Se recibirán las cantidades del último borrador guardado.</p>
            @foreach ($lineas as $linea)
                <div class="row g-2 mb-3 align-items-end">
                    <div class="col-md-4">{{ $linea->producto }} · {{ $linea->cantidad }} unidades de venta</div>
                    <label class="col-md-4">Código de lote
                        <input class="form-control" name="lotes[{{ $linea->id }}][codigo]" maxlength="50"
                            value="{{ old('lotes.' . $linea->id . '.codigo') }}" required>
                    </label>
                    <label class="col-md-4">Vencimiento {{ $linea->control_vencimiento ? '(obligatorio)' : '(opcional)' }}
                        <input class="form-control" name="lotes[{{ $linea->id }}][vencimiento]" type="date"
                            value="{{ old('lotes.' . $linea->id . '.vencimiento') }}" @if ($linea->control_vencimiento) required @endif>
                    </label>
                </div>
            @endforeach
            <div><button class="btn btn-success">Confirmar recepción</button></div>
        </form>
        <form method="POST" action="{{ route('compras.cancelar', $compra->id) }}"
            onsubmit="return confirm('¿Cancelar este borrador?')">
            @csrf
            <button class="btn btn-outline-danger">Cancelar borrador</button>
        </form>
    @elseif ($compra)
        <div class="card card-body">
            <h2 class="h5">Detalle de compra</h2>
            <ul class="mb-0">
                @foreach ($lineas as $linea)
                    <li>{{ $linea->producto }} · {{ $linea->cantidad }} × S/ {{ $linea->costo_unitario }}
                        @if ($linea->codigo_lote)
                            · Lote {{ $linea->codigo_lote }}
                            @if ($linea->vencimiento) · Vence {{ $linea->vencimiento }} @endif
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection