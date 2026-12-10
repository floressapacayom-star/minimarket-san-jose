<?php $__env->startSection('title', 'Inventario inicial'); ?>
<?php $__env->startSection('page_title', 'Registrar inventario ostias'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
    <form class="card card-body" method="POST" action="<?php echo e(route('inventario.inicial.store')); ?>">
        <?php echo csrf_field(); ?>
        <p>Registra mercadería que ya existía al iniciar el control. Cada alta crea un lote y una entrada en el Kardex.</p>
        <div class="row g-3 mb-3">
            <label class="col-md-6">Producto
                <select name="producto_id" class="form-select" required>
                    <option value="">Elige un producto</option>
                    <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($producto->id); ?>" <?php if((string) old('producto_id') === (string) $producto->id): echo 'selected'; endif; ?>>
                            <?php echo e($producto->sku); ?> · <?php echo e($producto->nombre); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="col-md-6">Código del nuevo lote
                <input name="codigo" class="form-control" maxlength="50" value="<?php echo e(old('codigo')); ?>" required>
            </label>
            <label class="col-md-4">Unidades existentes
                <input name="cantidad" class="form-control" type="number" min="1" max="2147483647" step="1"
                    value="<?php echo e(old('cantidad')); ?>" required>
            </label>
            <label class="col-md-4">Costo unitario en soles
                <input name="costo" class="form-control" type="number" min="0.0001" step="0.0001" value="<?php echo e(old('costo')); ?>"
                    required>
            </label>
            <label class="col-md-4">Vencimiento, si corresponde
                <input name="vencimiento" class="form-control" type="date" value="<?php echo e(old('vencimiento')); ?>">
            </label>
            <label class="col-12">Motivo
                <input name="motivo" class="form-control" maxlength="250" value="<?php echo e(old('motivo')); ?>" required>
            </label>
        </div>
        <div><button class="btn btn-primary">Registrar lote inicial</button></div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/inventario/inicial.blade.php ENDPATH**/ ?>