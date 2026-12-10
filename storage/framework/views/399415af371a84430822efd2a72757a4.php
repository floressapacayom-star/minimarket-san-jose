<?php $__env->startSection('title', 'Caja'); ?>
<?php $__env->startSection('page_title', 'Caja y arqueo'); ?>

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

<?php if(! $esAdmin && ! $tieneAbierta): ?>
    <section class="card card-body mb-3">
        <h2 class="h5">Abrir caja</h2>
        <?php $__empty_1 = true; $__currentLoopData = $cajas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $caja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <form method="POST" action="<?php echo e(route('caja.abrir', $caja->id)); ?>" class="d-flex flex-wrap gap-2 align-items-end mb-2">
                <?php echo csrf_field(); ?>
                <label for="fondo-<?php echo e($caja->id); ?>">Fondo inicial en soles · <?php echo e($caja->nombre); ?>

                    <input id="fondo-<?php echo e($caja->id); ?>" name="fondo" type="number" min="0" max="9999999999.99"
                           step="0.01" value="<?php echo e(old('fondo')); ?>" class="form-control" required>
                </label>
                <button class="btn btn-primary">Abrir <?php echo e($caja->nombre); ?></button>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="mb-0">No hay cajas disponibles.</p>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php $__empty_1 = true; $__currentLoopData = $sesiones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sesion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <section class="card mb-3">
        <div class="card-body">
            <h2 class="h5"><?php echo e($sesion->caja); ?> · Sesión <?php echo e($sesion->id); ?></h2>
            <p><?php echo e($sesion->operador); ?> · <?php echo e($sesion->estado); ?> · Apertura <?php echo e(\Illuminate\Support\Carbon::parse($sesion->apertura_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?></p>
            <p>Fondo inicial <strong>S/ <?php echo e($sesion->fondo_inicial); ?></strong> ·
                Efectivo esperado <strong>S/ <?php echo e($sesion->efectivo_esperado ?? $sesion->saldo_actual); ?></strong></p>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span>Gastos en efectivo <strong>S/ <?php echo e($sesion->total_gastos); ?></strong></span>
                <?php if($esAdmin): ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('caja.gastos', $sesion->id)); ?>">
                        <?php echo e($sesion->estado === 'ABIERTA' ? 'Registrar o ver gastos' : 'Ver gastos'); ?>

                    </a>
                <?php endif; ?>
            </div>

            <p>Reembolsos en efectivo <strong>S/ <?php echo e($sesion->total_reembolsado); ?></strong></p>
            <h3 class="h6">Cobros originales de ventas</h3>
            <dl class="row g-2 mb-3">
                <?php $__currentLoopData = [
                    'Efectivo' => $sesion->efectivo,
                    'Tarjeta' => $sesion->tarjeta,
                    'Transferencia' => $sesion->transferencia,
                    'Total cobrado' => $sesion->total_cobrado,
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medio => $importe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-6 col-lg-3">
                        <div class="border rounded p-2 h-100">
                            <dt><?php echo e($medio); ?></dt>
                            <dd class="mb-0">S/ <?php echo e($importe ?? '0.00'); ?></dd>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </dl>

            <?php if($sesion->estado === 'ABIERTA'): ?>
                <form method="POST" action="<?php echo e(route('caja.cerrar', $sesion->id)); ?>"
                      class="d-flex flex-wrap gap-2 align-items-end" onsubmit="return confirm('¿Confirmar el cierre de esta sesión?')">
                    <?php echo csrf_field(); ?>
                    <label>Efectivo contado en soles
                        <input class="form-control" name="declarado" type="number" min="0"
                               max="9999999999.99" step="0.01" required>
                    </label>
                    <label>Observación (opcional)
                        <input class="form-control" name="observacion" maxlength="250">
                    </label>
                    <button class="btn btn-primary">Cerrar y guardar arqueo</button>
                </form>
            <?php else: ?>
                <p class="mb-1">Efectivo declarado <strong>S/ <?php echo e($sesion->efectivo_declarado); ?></strong> ·
                    Diferencia <strong>S/ <?php echo e($sesion->diferencia); ?></strong></p>
                <p class="mb-1">Cierre <?php echo e(\Illuminate\Support\Carbon::parse($sesion->cierre_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?></p>
                <?php if($sesion->observacion): ?>
                    <p class="mb-0"><?php echo e($sesion->observacion); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-secondary">Todavía no hay sesiones de caja.</p>
<?php endif; ?>
<?php echo e($sesiones->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/caja/index.blade.php ENDPATH**/ ?>