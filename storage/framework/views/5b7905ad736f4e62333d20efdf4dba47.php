<?php $__env->startSection('title', 'Historial de ventas'); ?>
<?php $__env->startSection('page_title', 'Historial de ventas'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>
    <form action="<?php echo e(route('ventas.historial')); ?>" method="GET" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <label class="col-md-4">Folio
                <input class="form-control" name="folio" type="search" maxlength="30"
                    value="<?php echo e(old('folio', $filtros['folio'] ?? '')); ?>">
            </label>
            <label class="col-md-2">Desde
                <input class="form-control" name="desde" type="date" value="<?php echo e(old('desde', $filtros['desde'] ?? '')); ?>">
            </label>
            <label class="col-md-2">Hasta
                <input class="form-control" name="hasta" type="date" value="<?php echo e(old('hasta', $filtros['hasta'] ?? '')); ?>">
            </label>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary">Buscar</button>
                <a class="btn btn-outline-secondary" href="<?php echo e(route('ventas.historial')); ?>">Limpiar</a>
            </div>
        </div>
    </form>

    <section class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Folio</th>
                        <th scope="col">Fecha (Perú)</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Cajero</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Total</th>
                        <th scope="col">Medios de pago</th>
                        <th scope="col">Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $ventas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($venta->folio); ?></td>
                            <td><?php echo e(\Illuminate\Support\Carbon::parse($venta->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?>

                            </td>
                            <td><?php echo e($venta->cliente_nombre ?? 'Consumidor general'); ?></td>
                            <td><?php echo e($venta->cajero); ?></td>
                            <td><?php echo e($venta->estado); ?></td>
                            <td>S/ <?php echo e($venta->total); ?></td>
                            <td>
                                <?php $__empty_2 = true; $__currentLoopData = $pagos->get($venta->id, []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div><?php echo e(ucfirst(strtolower($pago->metodo))); ?> · S/ <?php echo e($pago->monto_aplicado); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('pos.ticket', $venta->id)); ?>">Ver
                                    ticket</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">No hay ventas para estos filtros.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($ventas->hasPages()): ?>
            <div class="card-footer"><?php echo e($ventas->links('pagination::bootstrap-5')); ?></div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/ventas/historial.blade.php ENDPATH**/ ?>