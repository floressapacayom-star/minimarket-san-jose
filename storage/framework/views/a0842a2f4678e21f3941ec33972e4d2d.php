<?php $__env->startSection('title', 'Control administrativo'); ?>
<?php $__env->startSection('page_title', 'Control administrativo'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <form class="card card-body h-100" method="POST" action="<?php echo e(route('administracion.autorizar')); ?>">
                <?php echo csrf_field(); ?>
                <h2 class="h5">Autorizar descuento</h2>
                <p class="small text-secondary">Autoriza un descuento fijo para una línea de venta. El cajero puede usarlo
                    una vez en los próximos 30 minutos.</p>
                <label class="mb-2">Cajero
                    <select class="form-select" name="cajero_id" required>
                        <option value="">Elige un cajero</option>
                        <?php $__currentLoopData = $cajeros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cajero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cajero->id); ?>" <?php if((string) old('cajero_id') === (string) $cajero->id): echo 'selected'; endif; ?>>
                                <?php echo e($cajero->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label class="mb-2">Producto
                    <select class="form-select" name="producto_id" required>
                        <option value="">Elige un producto</option>
                        <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($producto->id); ?>" <?php if((string) old('producto_id') === (string) $producto->id): echo 'selected'; endif; ?>>
                                <?php echo e($producto->sku); ?> · <?php echo e($producto->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label class="mb-2">Descuento en soles
                    <input class="form-control" name="importe" type="number" step="0.01" min="0.01" max="9999999999.99"
                        value="<?php echo e(old('importe')); ?>" required>
                </label>
                <label class="mb-3">Motivo
                    <input class="form-control" name="motivo" maxlength="250" value="<?php echo e(old('motivo')); ?>" required>
                </label>
                <div><button class="btn btn-primary">Autorizar</button></div>
            </form>
        </div>
        <div class="col-lg-6">
            <form class="card card-body h-100" method="POST" action="<?php echo e(route('administracion.configurar')); ?>">
                <?php echo csrf_field(); ?>
                <h2 class="h5">Datos del negocio</h2>
                <label class="mb-2">Nombre comercial
                    <input class="form-control" name="nombre" maxlength="100"
                        value="<?php echo e(old('nombre', config('negocio.nombre'))); ?>" required>
                </label>
                <label class="mb-2">Dirección
                    <input class="form-control" name="direccion" maxlength="200"
                        value="<?php echo e(old('direccion', config('negocio.direccion'))); ?>">
                </label>
                <label class="mb-3">Mensaje del ticket
                    <input class="form-control" name="pie_ticket" maxlength="250"
                        value="<?php echo e(old('pie_ticket', config('negocio.pie_ticket'))); ?>">
                </label>
                <div><button class="btn btn-primary">Guardar datos</button></div>
            </form>
        </div>
    </div>

    <section class="card mb-4">
        <h2 class="card-header h5">Autorizaciones recientes</h2>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Cajero</th>
                        <th>Producto</th>
                        <th>Importe</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $autorizaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($fila->name); ?></td>
                            <td><?php echo e($fila->nombre); ?></td>
                            <td>S/ <?php echo e($fila->importe); ?></td>
                            <td><?php echo e($fila->motivo); ?></td>
                            <td><?php echo e($fila->detalle_venta_id ? 'Usada' : ($fila->expira_at > now('UTC')->toDateTimeString() ? 'Disponible' : 'Vencida')); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5">Todavía no hay autorizaciones.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="card">
        <h2 class="card-header h5">Bitácora de operaciones</h2>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Fecha (Perú)</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Referencia interna</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $auditoria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e(\Illuminate\Support\Carbon::parse($fila->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?>

                            </td>
                            <td><?php echo e($fila->name); ?></td>
                            <td><?php echo e($fila->accion); ?></td>
                            <td><?php echo e($fila->entidad); ?> <?php echo e($fila->entidad_id ?: ''); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4">La bitácora comienza con las operaciones nuevas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($auditoria->hasPages()): ?>
        <div class="card-footer"><?php echo e($auditoria->links('pagination::bootstrap-5')); ?></div> <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/administracion/control.blade.php ENDPATH**/ ?>