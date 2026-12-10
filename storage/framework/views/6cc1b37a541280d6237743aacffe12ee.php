<?php $__env->startSection('page_title', $compra ? 'Compra ' . $compra->referencia : 'Nueva compra'); ?>
<?php $__env->startSection('content'); ?>
    <a class="btn btn-outline-secondary mb-3" href="<?php echo e(route('compras.index')); ?>">Volver a Compras</a>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if($compra): ?>
        <p>Estado: <strong><?php echo e($compra->estado); ?></strong> · Total: <strong>S/ <?php echo e($compra->total); ?></strong></p>
    <?php endif; ?>
    <?php if(!$compra || $compra->estado === 'BORRADOR'): ?>
        <?php
            $filas = old('lineas', $lineas->map(fn($fila) => (array) $fila)->all());
            $filas = is_array($filas) && $filas ? array_values($filas) : [[]];
        ?>
        <form class="card card-body mb-3" method="POST"
            action="<?php echo e($compra ? route('compras.update', $compra->id) : route('compras.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php if($compra): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>
            <label class="mb-2">Proveedor
                <select class="form-select" name="proveedor_id" required>
                    <option value="">Selecciona un proveedor</option>
                    <?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proveedor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($proveedor->id); ?>" <?php if((string) old('proveedor_id', $compra?->proveedor_id) === (string) $proveedor->id): echo 'selected'; endif; ?>>
                            <?php echo e($proveedor->razon_social); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="mb-2">Referencia de compra
                <input class="form-control" name="referencia" maxlength="50"
                    value="<?php echo e(old('referencia', $compra?->referencia)); ?>" required>
            </label>
            <label class="mb-3">Observación (opcional)
                <input class="form-control" name="observacion" maxlength="250"
                    value="<?php echo e(old('observacion', $compra?->observacion)); ?>">
            </label>
            <div id="lineas-compra">
                <?php $__currentLoopData = $filas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="row g-2 mb-3 align-items-end" data-linea>
                        <label class="col-md-5">Producto
                            <select class="form-select" name="lineas[<?php echo e($i); ?>][producto_id]" required>
                                <option value="">Selecciona un producto</option>
                                <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($producto->id); ?>" <?php if((string) ($fila['producto_id'] ?? '') === (string) $producto->id): echo 'selected'; endif; ?>>
                                        <?php echo e($producto->sku); ?> · <?php echo e($producto->nombre); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>
                        <label class="col-md-2">Cantidad
                            <input class="form-control" name="lineas[<?php echo e($i); ?>][cantidad]" type="number" min="1" max="100000"
                                value="<?php echo e($fila['cantidad'] ?? 1); ?>" required>
                        </label>
                        <label class="col-md-3">Costo unitario (S/)
                            <input class="form-control" name="lineas[<?php echo e($i); ?>][costo_unitario]" type="number" min="0.0001"
                                step="0.0001" value="<?php echo e($fila['costo_unitario'] ?? ''); ?>" required>
                        </label>
                        <div class="col-md-2"><button class="btn btn-outline-danger" type="button" data-quitar>Quitar</button></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" type="button" id="agregar-linea">Agregar producto</button>
                <button class="btn btn-primary">Guardar borrador</button>
            </div>
        </form>
        <?php $__env->startPush('scripts'); ?>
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
        <?php $__env->stopPush(); ?>
    <?php endif; ?>
    <?php if($compra?->estado === 'BORRADOR'): ?>
        <form class="card card-body mb-3" method="POST" action="<?php echo e(route('compras.recibir', $compra->id)); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="solicitud" value="<?php echo e(old('solicitud', $solicitud)); ?>">
            <h2 class="h5">Recibir mercadería</h2>
            <p>Se recibirán las cantidades del último borrador guardado.</p>
            <?php $__currentLoopData = $lineas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row g-2 mb-3 align-items-end">
                    <div class="col-md-4"><?php echo e($linea->producto); ?> · <?php echo e($linea->cantidad); ?> unidades de venta</div>
                    <label class="col-md-4">Código de lote
                        <input class="form-control" name="lotes[<?php echo e($linea->id); ?>][codigo]" maxlength="50"
                            value="<?php echo e(old('lotes.' . $linea->id . '.codigo')); ?>" required>
                    </label>
                    <label class="col-md-4">Vencimiento <?php echo e($linea->control_vencimiento ? '(obligatorio)' : '(opcional)'); ?>

                        <input class="form-control" name="lotes[<?php echo e($linea->id); ?>][vencimiento]" type="date"
                            value="<?php echo e(old('lotes.' . $linea->id . '.vencimiento')); ?>" <?php if($linea->control_vencimiento): ?> required <?php endif; ?>>
                    </label>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div><button class="btn btn-success">Confirmar recepción</button></div>
        </form>
        <form method="POST" action="<?php echo e(route('compras.cancelar', $compra->id)); ?>"
            onsubmit="return confirm('¿Cancelar este borrador?')">
            <?php echo csrf_field(); ?>
            <button class="btn btn-outline-danger">Cancelar borrador</button>
        </form>
    <?php elseif($compra): ?>
        <div class="card card-body">
            <h2 class="h5">Detalle de compra</h2>
            <ul class="mb-0">
                <?php $__currentLoopData = $lineas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($linea->producto); ?> · <?php echo e($linea->cantidad); ?> × S/ <?php echo e($linea->costo_unitario); ?>

                        <?php if($linea->codigo_lote): ?>
                            · Lote <?php echo e($linea->codigo_lote); ?>

                            <?php if($linea->vencimiento): ?> · Vence <?php echo e($linea->vencimiento); ?> <?php endif; ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/compras/formulario.blade.php ENDPATH**/ ?>