<?php $__env->startSection('title', 'Reporte de ventas'); ?>
<?php $__env->startSection('page_title', 'Reporte de ventas'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form action="<?php echo e(route('ventas.reporte')); ?>" method="GET" class="card card-body mb-3 d-print-none">
        <div class="d-flex flex-wrap align-items-end gap-2">
            <label>Desde <input class="form-control" type="date" name="desde" value="<?php echo e(old('desde', $desde)); ?>"
                    required></label>
            <label>Hasta <input class="form-control" type="date" name="hasta" value="<?php echo e(old('hasta', $hasta)); ?>"
                    required></label>
            <label>Cajero de la venta
                <select class="form-select" name="cajero">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $cajeros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($fila->id); ?>" <?php if((string) $cajero === (string) $fila->id): echo 'selected'; endif; ?>><?php echo e($fila->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label>Producto
                <select class="form-select" name="producto">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($fila->id); ?>" <?php if((string) $producto === (string) $fila->id): echo 'selected'; endif; ?>><?php echo e($fila->sku); ?> ·
                            <?php echo e($fila->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label>Estado actual
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="CONFIRMADA" <?php if($estado === 'CONFIRMADA'): echo 'selected'; endif; ?>>Confirmada</option>
                    <option value="ANULADA" <?php if($estado === 'ANULADA'): echo 'selected'; endif; ?>>Anulada</option>
                </select>
            </label>
            <button class="btn btn-primary">Consultar</button>
            <button class="btn btn-outline-primary" type="button" onclick="window.print()">Imprimir</button>
            <a class="btn btn-outline-primary"
                href="<?php echo e(route('ventas.reporte', ['desde' => $desde, 'hasta' => $hasta, 'cajero' => $cajero, 'producto' => $producto, 'estado' => $estado, 'formato' => 'csv'])); ?>">Descargar
                CSV</a>
        </div>
    </form>

    <p class="text-secondary">Fechas de Perú. Cada reembolso se muestra en el día en que se registró. El neto es lo cobrado
        después de descuentos menos los reembolsos.</p>

    <p>Período <?php echo e($desde); ?> al <?php echo e($hasta); ?>. Gastos de caja de todo el período <strong>S/ <?php echo e($gastos); ?></strong>.</p>
    <p class="text-secondary">El margen referencial resta el costo neto al importe neto. El costo se recupera solo al
        reintegrar unidades. Los gastos de caja se muestran por separado.</p>
    <div class="card table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">Día</th>
                    <th scope="col">Ventas</th>
                    <th scope="col">Bruto</th>
                    <th scope="col">Descuentos</th>
                    <th scope="col">Cobrado</th>
                    <th scope="col">Reembolsos</th>
                    <th scope="col">Anulaciones</th>
                    <th scope="col">Neto</th>
                    <th scope="col">Costo neto</th>
                    <th scope="col">Margen</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($dia->dia); ?></td>
                        <td><?php echo e($dia->operaciones); ?></td>
                        <td>S/ <?php echo e($dia->bruto); ?></td>
                        <td>S/ <?php echo e($dia->descuentos); ?></td>
                        <td>S/ <?php echo e($dia->cobrado); ?></td>
                        <td>S/ <?php echo e($dia->reembolsado); ?></td>
                        <td><?php echo e($dia->anulaciones); ?></td>
                        <td>S/ <?php echo e($dia->neto); ?></td>
                        <td>S/ <?php echo e($dia->costo_neto); ?></td>
                        <td>S/ <?php echo e($dia->margen); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="text-center py-4">No hay ventas ni reembolsos en estas fechas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-light fw-semibold">
                <tr>
                    <th scope="row">Total</th>
                    <td><?php echo e($totales->operaciones); ?></td>
                    <td>S/ <?php echo e($totales->bruto); ?></td>
                    <td>S/ <?php echo e($totales->descuentos); ?></td>
                    <td>S/ <?php echo e($totales->cobrado); ?></td>
                    <td>S/ <?php echo e($totales->reembolsado); ?></td>
                    <td><?php echo e($totales->anulaciones); ?></td>
                    <td>S/ <?php echo e($totales->neto); ?></td>
                    <td>S/ <?php echo e($totales->costo_neto); ?></td>
                    <td>S/ <?php echo e($totales->margen); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/ventas/reporte.blade.php ENDPATH**/ ?>