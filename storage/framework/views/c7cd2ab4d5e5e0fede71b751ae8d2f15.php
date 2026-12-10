<?php $__env->startSection('title', 'Panel principal'); ?>
<?php $__env->startSection('page_title', 'Panel principal'); ?>

<?php $__env->startSection('content'); ?>
    <section class="welcome-card mb-4">
        <h2 class="fw-bold mb-1"><?php echo e(config('negocio.nombre')); ?></h2>
        <p class="mb-0"><?php echo e(now('America/Lima')->format('d/m/Y')); ?></p>
    </section>
    <div class="row g-3 mb-4">
        <?php $__currentLoopData = $indicadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $titulo => $valor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-sm-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <p class="text-secondary mb-2"><?php echo e($titulo); ?></p>
                        <strong class="fs-4"><?php echo e($valor); ?></strong>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($rol !== 'ALMACENERO'): ?>
        <section class="card shadow-sm">
            <h2 class="card-header h5">Ventas recientes</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ventas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><a href="<?php echo e(route('pos.ticket', $venta->id)); ?>"><?php echo e($venta->folio); ?></a></td>
                                <td><?php echo e($venta->cliente_nombre ?? 'Consumidor general'); ?></td>
                                <td>S/ <?php echo e($venta->total); ?></td>
                                <td><?php echo e($venta->estado); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-secondary">Todavía no hay ventas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php else: ?>
        <a class="btn btn-primary" href="<?php echo e(route('inventario.index')); ?>">Consultar inventario</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/dashboard.blade.php ENDPATH**/ ?>