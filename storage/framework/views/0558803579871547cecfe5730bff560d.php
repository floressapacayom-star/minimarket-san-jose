<?php $__env->startSection('title', 'Gastos de caja'); ?>
<?php $__env->startSection('page_title', 'Gastos de caja'); ?>

<?php $__env->startSection('content'); ?>
<a class="btn btn-outline-secondary mb-3" href="<?php echo e(route('caja.index')); ?>">Volver a Caja y arqueo</a>
<h2 class="h5"><?php echo e($sesion->caja); ?> · Sesión <?php echo e($sesion->id); ?> · <?php echo e($sesion->estado); ?></h2>

<?php if($errors->any()): ?>
    <div class="alert alert-danger" role="alert">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<?php if($sesion->estado === 'ABIERTA'): ?>
    <form class="card card-body mb-3" action="<?php echo e(route('caja.gastos.store', $sesion->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="solicitud" value="<?php echo e(old('solicitud', $solicitud)); ?>">
        <div class="row g-2 align-items-end">
            <label class="col-md-6">Concepto
                <input class="form-control" name="concepto" value="<?php echo e(old('concepto')); ?>" maxlength="200" required>
            </label>
            <label class="col-md-3">Importe en efectivo (S/)
                <input class="form-control" type="number" name="importe" value="<?php echo e(old('importe')); ?>"
                       step="0.01" min="0.01" max="9999999999.99" required>
            </label>
            <div class="col-md-3"><button class="btn btn-primary">Registrar gasto</button></div>
        </div>
    </form>
<?php endif; ?>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th scope="col">Fecha (Perú)</th><th scope="col">Concepto</th><th scope="col">Responsable</th><th scope="col">Importe</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $gastos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gasto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(\Illuminate\Support\Carbon::parse($gasto->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e($gasto->concepto); ?></td><td><?php echo e($gasto->operador); ?></td><td>S/ <?php echo e($gasto->importe); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center py-4">Esta sesión todavía no tiene gastos.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($gastos->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/caja/gastos.blade.php ENDPATH**/ ?>