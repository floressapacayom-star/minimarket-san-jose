<?php $__env->startSection('title', 'Valorización'); ?>
<?php $__env->startSection('page_title', 'Valorización de inventario'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
    <div class="alert alert-danger"><?php echo e($errors->first()); ?></div> <?php endif; ?>
    <form class="d-flex gap-2 mb-3 d-print-none" method="GET" action="<?php echo e(route('inventario.valorizacion')); ?>">
        <label class="visually-hidden" for="buscar">Producto o lote</label>
        <input id="buscar" class="form-control" name="buscar" maxlength="100" value="<?php echo e($buscar); ?>"
            placeholder="Producto, SKU o lote">
        <button class="btn btn-primary">Buscar</button>
        <button class="btn btn-outline-primary" type="button" onclick="window.print()">Imprimir página</button>
    </form>
    <p>Valor del stock físico que coincide con la búsqueda <strong>S/
            <?php echo e(number_format((float) $total, 2, '.', ',')); ?></strong></p>
    <div class="card table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Lote</th>
                    <th>Unidades</th>
                    <th>Costo unitario</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $lotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($lote->sku); ?> · <?php echo e($lote->nombre); ?></td>
                        <td><a href="<?php echo e(route('inventario.kardex', $lote->id)); ?>"><?php echo e($lote->codigo); ?></a></td>
                        <td><?php echo e($lote->cantidad_disponible); ?></td>
                        <td>S/ <?php echo e(number_format((float) $lote->costo_unitario, 2, '.', ',')); ?></td>
                        <td>S/ <?php echo e(number_format((float) $lote->valor, 2, '.', ',')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">No hay lotes con saldo para esta búsqueda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="d-print-none">
        <?php echo e($lotes->links('pagination::bootstrap-5')); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/inventario/valorizacion.blade.php ENDPATH**/ ?>