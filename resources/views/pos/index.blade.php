@extends('layouts.app')
@section('title', 'Punto de venta')
@section('page_title', 'Punto de venta')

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

    @if (!$sesion)
        <div class="alert alert-warning">Abre una sesión de caja para registrar ventas.</div>
        <a class="btn btn-primary" href="{{ route('caja.index') }}">Ir a Caja y arqueo</a>
    @elseif ($productos->isEmpty())
        <div class="alert alert-info">No hay productos activos con stock vendible.</div>
    @else
        @php
            $filas = old('lineas', [[]]);
            $filas = is_array($filas) && $filas ? array_values(array_slice($filas, 0, 30)) : [[]];
        @endphp
        <form method="POST" action="{{ route('pos.store') }}" class="card card-body">
            @csrf
            <input type="hidden" name="solicitud" value="{{ old('solicitud', $solicitud) }}">
            <label class="form-label mb-3">Cliente
                <select class="form-select" name="cliente_id">
                    <option value="">Consumidor general</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected((string) old('cliente_id') === (string) $cliente->id)>
                            {{ $cliente->nombre }} · {{ $cliente->tipo_documento }} {{ $cliente->numero_documento }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label for="buscar-pos" class="form-label">Buscar por nombre, SKU o código de barras</label>
            <input id="buscar-pos" class="form-control mb-3" type="search" autocomplete="off">

            <div id="carrito">
                @foreach ($filas as $i => $fila)
                    <div class="row g-2 align-items-end mb-3" data-fila>
                        <label class="col-md-6">Producto
                            <select class="form-select" name="lineas[{{ $i }}][producto_id]" required>
                                <option value="">Selecciona un producto</option>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}" data-precio="{{ $producto->precio_venta }}"
                                        data-barras="{{ $producto->codigo_barras }}" @selected((string) ($fila['producto_id'] ?? '') === (string) $producto->id)>
                                        {{ $producto->sku }} · {{ $producto->nombre }} · S/ {{ $producto->precio_venta }} · Stock
                                        {{ $producto->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        @if ($descuentos->isNotEmpty())
                            <label class="col-md-6">Descuento autorizado
                                <select class="form-select" name="lineas[{{ $i }}][autorizacion_id]" data-descuento>
                                    <option value="">Sin descuento</option>
                                    @foreach ($descuentos as $descuento)
                                        <option value="{{ $descuento->id }}" data-producto="{{ $descuento->producto_id }}"
                                            data-importe="{{ $descuento->importe }}" @selected((string) ($fila['autorizacion_id'] ?? '') === (string) $descuento->id)>
                                            S/ {{ $descuento->importe }} · {{ $descuento->motivo }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                        <input type="hidden" name="lineas[{{ $i }}][precio]" data-precio-linea>
                        <label class="col-md-3">Cantidad
                            <input class="form-control" type="number" name="lineas[{{ $i }}][cantidad]" min="1" max="100000"
                                step="1" value="{{ $fila['cantidad'] ?? 1 }}" required>
                        </label>
                        <div class="col-md-3"><button class="btn btn-outline-danger" type="button" data-quitar>Quitar</button></div>
                    </div>
                @endforeach
            </div>

            <div class="mb-3"><button id="agregar-pos" class="btn btn-outline-primary" type="button">Agregar línea</button>
            </div>
            <fieldset class="border rounded p-3 mb-3">
                <legend class="h6">Tarjeta y transferencia</legend>
                <p class="small text-secondary">Registra únicamente pagos ya confirmados. Usa la referencia de la operación.</p>
                @foreach (['tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia'] as $campo => $etiqueta)
                    <div class="row g-2 mb-2">
                        <label class="col-md-4">{{ $etiqueta }} (S/)
                            <input class="form-control" data-digital type="number" name="{{ $campo }}" min="0" max="9999999999.99"
                                step="0.01" value="{{ old($campo) }}">
                        </label>
                        <label class="col-md-8">Referencia de {{ strtolower($etiqueta) }}
                            <input class="form-control" data-referencia name="referencia_{{ $campo }}" maxlength="80"
                                value="{{ old('referencia_' . $campo) }}">
                        </label>
                    </div>
                @endforeach
            </fieldset>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">Saldo en efectivo <strong id="saldo-pos">S/ 0.00</strong></div>
                <div class="col-md-4">Total <strong id="total-pos">S/ 0.00</strong></div>
                <label class="col-md-4">Efectivo recibido (S/)
                    <input id="efectivo-pos" class="form-control" type="number" name="efectivo" min="0" max="9999999999.99"
                        step="0.01" value="{{ old('efectivo') }}">
                </label>
                <div class="col-md-4">Vuelto <strong id="vuelto-pos">—</strong></div>
            </div>
            <div class="mt-3"><button class="btn btn-success" type="submit">Confirmar venta</button></div>
        </form>

        @push('scripts')
            <script>
                const carrito = document.querySelector('#carrito');
                const plantillaPos = carrito.firstElementChild.cloneNode(true);
                const efectivoPos = document.querySelector('#efectivo-pos');
                const buscadorPos = document.querySelector('#buscar-pos');
                let siguientePos = carrito.children.length;

                function aCentimos(importe) {
                    if (!/^\d+(\.\d{1,2})?$/.test(importe)) return 0n;
                    const [entero, decimal = ''] = importe.split('.');
                    return BigInt(entero) * 100n + BigInt(decimal.padEnd(2, '0'));
                }

                function mostrarSoles(centimos) {
                    return 'S/ ' + centimos / 100n + '.' + String(centimos % 100n).padStart(2, '0');
                }

                function actualizarPos() {
                    let total = 0n;
                    carrito.querySelectorAll('[data-fila]').forEach(fila => {
                        const cantidad = fila.querySelector('input[type=number]').value;
                        const precio = fila.querySelector('select').selectedOptions[0]?.dataset.precio ?? '';
                        fila.querySelector('[data-precio-linea]').value = precio;
                        const producto = fila.querySelector('select').value;
                        const selector = fila.querySelector('[data-descuento]');
                        const bruto = /^\d+$/.test(cantidad) ? BigInt(cantidad) * aCentimos(precio) : 0n;
                        if (selector) {
                            Array.from(selector.options).forEach(opcion => {
                                opcion.disabled = Boolean(opcion.value && opcion.dataset.producto !== producto);
                            });
                            if (selector.selectedOptions[0]?.disabled) selector.value = '';
                        }
                        const descuento = aCentimos(selector?.selectedOptions[0]?.dataset.importe ?? '');
                        if (selector) selector.setCustomValidity(descuento > bruto ? 'El descuento supera el importe de la línea.' : '');
                        total += descuento <= bruto ? bruto - descuento : bruto;
                    });
                    document.querySelector('#total-pos').textContent = mostrarSoles(total);
                    let digital = 0n;
                    document.querySelectorAll('[data-digital]').forEach(campo => {
                        const importe = aCentimos(campo.value);
                        digital += importe;
                        campo.closest('.row').querySelector('[data-referencia]').required = importe > 0n;
                    });
                    const saldo = total - digital;
                    document.querySelector('#saldo-pos').textContent = saldo < 0n ? 'Los pagos digitales superan el total' : mostrarSoles(saldo);
                    const vuelto = aCentimos(efectivoPos.value) - saldo;
                    document.querySelector('#vuelto-pos').textContent = saldo > 0n && vuelto >= 0n ? mostrarSoles(vuelto) : '—';
                }

                function filtrarPos() {
                    const termino = buscadorPos.value.trim().toLowerCase();
                    carrito.querySelectorAll('select:not([data-descuento]) option').forEach(opcion => {
                        const texto = (opcion.textContent + ' ' + (opcion.dataset.barras ?? '')).toLowerCase();
                        opcion.hidden = Boolean(opcion.value && !opcion.selected && !texto.includes(termino));
                    });
                }

                buscadorPos.addEventListener('input', filtrarPos);
                efectivoPos.addEventListener('input', actualizarPos);
                document.querySelectorAll('[data-digital]').forEach(campo => campo.addEventListener('input', actualizarPos));
                carrito.addEventListener('input', actualizarPos);
                carrito.addEventListener('change', filtrarPos);
                document.querySelector('#agregar-pos').addEventListener('click', () => {
                    if (carrito.children.length >= 30) return;
                    const fila = plantillaPos.cloneNode(true);
                    fila.querySelectorAll('[name]').forEach(campo => {
                        campo.name = campo.name.replace(/\[\d+\]/, '[' + siguientePos + ']');
                        campo.value = campo.type === 'number' ? '1' : '';
                    });
                    siguientePos++;
                    carrito.append(fila);
                    filtrarPos();
                    actualizarPos();
                });
                carrito.addEventListener('click', evento => {
                    const boton = evento.target.closest('[data-quitar]');
                    if (boton && carrito.children.length > 1) boton.closest('[data-fila]').remove();
                    actualizarPos();
                });
                actualizarPos();
            </script>
        @endpush
    @endif
@endsection