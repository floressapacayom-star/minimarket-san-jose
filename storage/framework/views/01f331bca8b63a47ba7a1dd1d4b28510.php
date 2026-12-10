<?php $__env->startSection('title', 'Punto de venta'); ?>
<?php $__env->startSection('page_title', 'Punto de venta'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if(!$sesion): ?>
        <div class="alert alert-warning">Abre una sesión de caja para registrar ventas.</div>
        <a class="btn btn-primary" href="<?php echo e(route('caja.index')); ?>">Ir a Caja y arqueo</a>
    <?php elseif($productos->isEmpty()): ?>
        <div class="alert alert-info">No hay productos activos con stock vendible.</div>
    <?php else: ?>
        <?php
            $filas = old('lineas', [[]]);
            $filas = is_array($filas) && $filas ? array_values(array_slice($filas, 0, 30)) : [[]];
        ?>
        <form method="POST" action="<?php echo e(route('pos.store')); ?>" class="card card-body">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="solicitud" value="<?php echo e(old('solicitud', $solicitud)); ?>">
            <label class="form-label mb-3">Cliente
                <select class="form-select" name="cliente_id">
                    <option value="">Consumidor general</option>
                    <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cliente->id); ?>" <?php if((string) old('cliente_id') === (string) $cliente->id): echo 'selected'; endif; ?>>
                            <?php echo e($cliente->nombre); ?> · <?php echo e($cliente->tipo_documento); ?> <?php echo e($cliente->numero_documento); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label for="buscar-pos" class="form-label">Buscar por nombre, SKU o código de barras</label>
            <input id="buscar-pos" class="form-control mb-3" type="search" autocomplete="off">

            <div id="carrito">
                <?php $__currentLoopData = $filas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="row g-2 align-items-end mb-3" data-fila>
                        <label class="col-md-6">Producto
                            <select class="form-select" name="lineas[<?php echo e($i); ?>][producto_id]" required>
                                <option value="">Selecciona un producto</option>
                                <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($producto->id); ?>" data-precio="<?php echo e($producto->precio_venta); ?>"
                                        data-barras="<?php echo e($producto->codigo_barras); ?>" <?php if((string) ($fila['producto_id'] ?? '') === (string) $producto->id): echo 'selected'; endif; ?>>
                                        <?php echo e($producto->sku); ?> · <?php echo e($producto->nombre); ?> · S/ <?php echo e($producto->precio_venta); ?> · Stock
                                        <?php echo e($producto->stock); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>
                        <?php if($descuentos->isNotEmpty()): ?>
                            <label class="col-md-6">Descuento autorizado
                                <select class="form-select" name="lineas[<?php echo e($i); ?>][autorizacion_id]" data-descuento>
                                    <option value="">Sin descuento</option>
                                    <?php $__currentLoopData = $descuentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descuento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($descuento->id); ?>" data-producto="<?php echo e($descuento->producto_id); ?>"
                                            data-importe="<?php echo e($descuento->importe); ?>" <?php if((string) ($fila['autorizacion_id'] ?? '') === (string) $descuento->id): echo 'selected'; endif; ?>>
                                            S/ <?php echo e($descuento->importe); ?> · <?php echo e($descuento->motivo); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                        <?php endif; ?>
                        <input type="hidden" name="lineas[<?php echo e($i); ?>][precio]" data-precio-linea>
                        <label class="col-md-3">Cantidad
                            <input class="form-control" type="number" name="lineas[<?php echo e($i); ?>][cantidad]" min="1" max="100000"
                                step="1" value="<?php echo e($fila['cantidad'] ?? 1); ?>" required>
                        </label>
                        <div class="col-md-3"><button class="btn btn-outline-danger" type="button" data-quitar>Quitar</button></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mb-3"><button id="agregar-pos" class="btn btn-outline-primary" type="button">Agregar línea</button>
            </div>
            <fieldset class="border rounded p-3 mb-3">
                <legend class="h6">Tarjeta y transferencia</legend>
                <p class="small text-secondary">Registra únicamente pagos ya confirmados. Usa la referencia de la operación.</p>
                <?php $__currentLoopData = ['tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo => $etiqueta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="row g-2 mb-2">
                        <label class="col-md-4"><?php echo e($etiqueta); ?> (S/)
                            <input class="form-control" data-digital type="number" name="<?php echo e($campo); ?>" min="0" max="9999999999.99"
                                step="0.01" value="<?php echo e(old($campo)); ?>">
                        </label>
                        <label class="col-md-8">Referencia de <?php echo e(strtolower($etiqueta)); ?>

                            <input class="form-control" data-referencia name="referencia_<?php echo e($campo); ?>" maxlength="80"
                                value="<?php echo e(old('referencia_' . $campo)); ?>">
                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </fieldset>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">Saldo en efectivo <strong id="saldo-pos">S/ 0.00</strong></div>
                <div class="col-md-4">Total <strong id="total-pos">S/ 0.00</strong></div>
                <label class="col-md-4">Efectivo recibido (S/)
                    <input id="efectivo-pos" class="form-control" type="number" name="efectivo" min="0" max="9999999999.99"
                        step="0.01" value="<?php echo e(old('efectivo')); ?>">
                </label>
                <div class="col-md-4">Vuelto <strong id="vuelto-pos">—</strong></div>
            </div>
            <div class="mt-3"><button class="btn btn-success" type="submit">Confirmar venta</button></div>
        </form>

        <?php $__env->startPush('scripts'); ?>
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
        <?php $__env->stopPush(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/pos/index.blade.php ENDPATH**/ ?>