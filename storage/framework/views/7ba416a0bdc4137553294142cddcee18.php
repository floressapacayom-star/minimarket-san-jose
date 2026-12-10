<?php $__env->startSection('title', 'Inventario'); ?>
<?php $__env->startSection('page_title', 'Inventario por producto y lote'); ?>

<?php $__env->startSection('content'); ?>
    <form method="GET" action="<?php echo e(route('inventario.index')); ?>" class="d-flex gap-2 mb-3">
        <label for="buscar" class="visually-hidden">Buscar producto</label>
        <input id="buscar" name="buscar" class="form-control" type="search" maxlength="150" value="<?php echo e($buscar); ?>"
            placeholder="Buscar por nombre o código">
        <button class="btn btn-primary">Buscar</button>
        <a class="btn btn-outline-secondary" href="<?php echo e(route('inventario.index')); ?>">Limpiar</a>
    </form>
    <?php $__errorArgs = ['buscar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="alert alert-danger"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <section class="card shadow-sm mb-3">
            <div class="card-header">
                <h2 class="h5 mb-2"><?php echo e($producto->nombre); ?> <small class="text-secondary"><?php echo e($producto->sku); ?></small></h2>
                <span class="me-3">Stock físico <strong><?php echo e($producto->fisico); ?></strong></span>
                <span class="me-3">Stock vendible <strong><?php echo e($producto->vendible); ?></strong></span>
                <span class="me-3">Mínimo <strong><?php echo e($producto->stock_minimo); ?></strong></span>
                <?php if(!$producto->activo): ?>
                    <span class="badge text-bg-secondary">Inactivo</span>
                <?php elseif($producto->vendible <= $producto->stock_minimo): ?>
                    <span class="badge text-bg-warning">Stock bajo</span>
                <?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Lote</th>
                            <th scope="col">Disponible</th>
                            <th scope="col">Vencimiento</th>
                            <th scope="col">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_2 = true; $__currentLoopData = $lotes->get($producto->id, []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                            <tr>
                                <td><?php echo e($lote->codigo); ?></td>
                                <td><?php echo e($lote->cantidad_disponible); ?></td>
                                <td>
                                    <?php echo e($lote->vencimiento ?? 'Sin fecha'); ?>

                                    <?php if($lote->cantidad_disponible > 0 && $lote->vencimiento !== null): ?>
                                        <?php if($lote->vencimiento < $hoy): ?>
                                            <span class="badge text-bg-danger">Vencido</span>
                                        <?php elseif($lote->vencimiento <= $limite): ?>
                                            <span class="badge text-bg-warning">Vence en 30 días o menos</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('inventario.kardex', $lote->id)); ?>">Ver
                                        Kardex</a></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <tr>
                                <td colspan="4" class="text-secondary">Este producto aún no tiene lotes.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">No se encontraron productos.</div>
    <?php endif; ?>
    <?php echo e($productos->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/inventario/index.blade.php ENDPATH**/ ?>