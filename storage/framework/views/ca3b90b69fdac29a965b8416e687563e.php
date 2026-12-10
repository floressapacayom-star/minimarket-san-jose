<?php $__env->startSection('page_title', 'Compras'); ?>
<?php $__env->startSection('content'); ?>
    <a class="btn btn-primary mb-3" href="<?php echo e(route('compras.create')); ?>">Nueva compra</a>
    <div class="card table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Referencia</th>
                    <th>Proveedor</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $compras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($compra->referencia); ?></td>
                        <td><?php echo e($compra->razon_social); ?></td>
                        <td>S/ <?php echo e($compra->total); ?></td>
                        <td><?php echo e($compra->estado); ?></td>
                        <td><a href="<?php echo e(route('compras.show', $compra->id)); ?>">Abrir</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">Todavía no hay compras.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php echo e($compras->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/compras/index.blade.php ENDPATH**/ ?>