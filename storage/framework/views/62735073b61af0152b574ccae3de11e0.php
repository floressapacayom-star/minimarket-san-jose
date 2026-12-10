<?php $__env->startSection('title', 'Devoluciones'); ?>
<?php $__env->startSection('page_title', 'Devoluciones de venta'); ?>

<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('pos.ticket', $venta->id)); ?>" class="btn btn-outline-secondary mb-3">Volver al ticket</a>
<h2 class="h5">Venta <?php echo e($venta->folio); ?></h2>
<?php if($errors->any()): ?>
    <div class="alert alert-danger" role="alert">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<?php if($venta->estado === 'CONFIRMADA' && $cajas->isNotEmpty() && $lineas->contains(fn ($linea) => $linea->cantidad > $linea->devueltas)): ?>
    <form method="POST" action="<?php echo e(route('ventas.devolucion.store', $venta->id)); ?>" class="card card-body mb-3"
          onsubmit="return confirm('¿Registrar el reembolso en efectivo?')">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="solicitud" value="<?php echo e(old('solicitud', $solicitud)); ?>">
        <label class="mb-3">Caja abierta que entrega el efectivo
            <select name="caja" class="form-select" required>
                <?php $__currentLoopData = $cajas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $caja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($caja->id); ?>" <?php if((string) old('caja') === (string) $caja->id): echo 'selected'; endif; ?>><?php echo e($caja->nombre); ?> · Sesión <?php echo e($caja->id); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <?php $__currentLoopData = $lineas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($linea->cantidad > $linea->devueltas): ?>
                <div class="row g-2 align-items-end border-bottom mb-2 pb-2">
                    <div class="col-md-5"><?php echo e($linea->nombre_historico); ?> · Lote <?php echo e($linea->codigo); ?>

                        <div class="small">Pendientes <?php echo e($linea->cantidad - $linea->devueltas); ?> · Importe original del lote S/ <?php echo e($linea->importe_asignado); ?> por <?php echo e($linea->cantidad); ?> unidad(es)</div>
                    </div>
                    <label class="col-md-3">Unidades que devuelve
                        <input class="form-control" type="number" name="lineas[<?php echo e($linea->id); ?>][cantidad]" min="0"
                               max="<?php echo e($linea->cantidad - $linea->devueltas); ?>" value="<?php echo e(old('lineas.'.$linea->id.'.cantidad', 0)); ?>" required>
                    </label>
                    <label class="col-md-4">Destino
                        <select class="form-select" name="lineas[<?php echo e($linea->id); ?>][destino]">
                            <option value="REINTEGRAR" <?php if(old('lineas.'.$linea->id.'.destino') !== 'MERMA'): echo 'selected'; endif; ?>>Reintegrar al lote (apto)</option>
                            <option value="MERMA" <?php if(old('lineas.'.$linea->id.'.destino') === 'MERMA'): echo 'selected'; endif; ?>>Merma (no apto)</option>
                        </select>
                    </label>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($historial->total() === 0): ?>
            <label class="mb-2">
                <input class="form-check-input" type="checkbox" name="anular" value="1" <?php if(old('anular')): echo 'checked'; endif; ?>>
                Anular la venta completa
            </label>
            <p class="small text-secondary">Para anular, indica todas las unidades vendidas y el destino de cada lote. La venta quedará como ANULADA.</p>
        <?php endif; ?>
        <label class="mb-2">Motivo
            <input class="form-control" name="motivo" maxlength="250" value="<?php echo e(old('motivo')); ?>" required>
        </label>
        <label class="mb-3">
            <input class="form-check-input" type="checkbox" name="efectivo_aceptado" value="1" required>
            El cliente acepta el reembolso en efectivo.
        </label>
        <div><button class="btn btn-primary">Registrar devolución</button></div>
    </form>
<?php elseif($cajas->isEmpty()): ?>
    <p class="alert alert-info">Abre una sesión de caja para registrar devoluciones.</p>
<?php else: ?>
    <p class="alert alert-info">Esta venta no tiene unidades disponibles para devolver.</p>
<?php endif; ?>

<h2 class="h5">Devoluciones registradas</h2>
<div class="card table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Número</th><th>Tipo</th><th>Motivo</th><th>Sesión</th><th>Reembolso</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $historial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($fila->id); ?></td><td><?php echo e($fila->tipo === 'ANULACION' ? 'Anulación' : 'Devolución'); ?></td><td><?php echo e($fila->motivo); ?></td><td><?php echo e($fila->sesion_caja_id); ?></td><td>S/ <?php echo e($fila->total); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5">Todavía no hay devoluciones.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($historial->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/ventas/devolucion.blade.php ENDPATH**/ ?>