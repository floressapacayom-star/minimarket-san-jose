<?php $__env->startSection('title', 'Ticket'); ?>
<?php $__env->startSection('page_title', 'Ticket de venta'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex gap-2 mb-3 d-print-none">
        <a class="btn btn-outline-primary" href="<?php echo e(route($esAdmin ? 'caja.index' : 'pos.index')); ?>">
            <?php echo e($esAdmin ? 'Volver a Caja' : 'Nueva venta'); ?>

        </a>
        <?php if($esAdmin): ?>
            <a class="btn btn-outline-danger" href="<?php echo e(route('ventas.devolucion', $venta->id)); ?>">Devoluciones</a>
        <?php endif; ?>
        <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir ticket</button>
    </div>
    <section class="card card-body">
        <h2 class="h5"><?php echo e(config('negocio.nombre')); ?> · <?php echo e($venta->folio); ?></h2>
        <?php if(config('negocio.direccion')): ?>
        <p><?php echo e(config('negocio.direccion')); ?></p> <?php endif; ?>
        <p>Ticket interno · <?php echo e($venta->cliente_nombre ?? 'Consumidor general'); ?></p>
        <p><?php echo e(\Illuminate\Support\Carbon::parse($venta->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?>

            · Cajero <?php echo e($venta->cajero); ?> · <?php echo e($venta->estado); ?></p>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Importe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $lineas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($linea->sku_historico); ?> · <?php echo e($linea->nombre_historico); ?></td>
                            <td><?php echo e($linea->cantidad); ?></td>
                            <td>S/ <?php echo e($linea->precio_unitario); ?></td>
                            <td>S/ <?php echo e($linea->importe); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php if($venta->descuento_total > 0): ?>
            <p>Subtotal S/ <?php echo e($venta->subtotal); ?> · Descuento S/ <?php echo e($venta->descuento_total); ?></p>
        <?php endif; ?>
        <p><strong>Total S/ <?php echo e($venta->total); ?></strong></p>
        <?php $__currentLoopData = $pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="mb-1">
                <?php echo e(ucfirst(strtolower($pago->metodo))); ?> · Aplicado S/ <?php echo e($pago->monto_aplicado); ?>

                <?php if($pago->metodo === 'EFECTIVO'): ?>
                    · Recibido S/ <?php echo e($pago->monto_recibido); ?> · Vuelto S/ <?php echo e($pago->vuelto); ?>

                <?php elseif($pago->referencia): ?>
                    · Referencia <?php echo e($pago->referencia); ?>

                <?php endif; ?>
            </p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if(config('negocio.pie_ticket')): ?>
        <p class="mt-3 mb-0"><?php echo e(config('negocio.pie_ticket')); ?></p> <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/pos/ticket.blade.php ENDPATH**/ ?>