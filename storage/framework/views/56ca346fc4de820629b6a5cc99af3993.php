

<?php $__env->startSection('title', 'Productos'); ?>
<?php $__env->startSection('page_title', 'Productos'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $puedeEditar = request()->attributes->get('rol_codigo') === 'ADMINISTRADOR';
        $campos = [
            'sku' => ['Código interno', 'text', 30, 'ARR-001'],
            'codigo_barras' => ['Código de barras (opcional)', 'text', 50, ''],
            'nombre' => ['Nombre del producto', 'text', 150, 'Arroz de 1 kg'],
            'precio_venta' => ['Precio de venta (S/)', 'number', null, '4.50'],
            'stock_minimo' => ['Stock mínimo de alerta', 'number', null, '5'],
        ];
    ?>

    <div class="row g-4">
        <?php if($puedeEditar): ?>
            <div class="col-12 col-xl-4">
                <section class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h2 class="card-title fw-bold">
                            <?php echo e($producto ? 'Editar producto' : 'Nuevo producto'); ?>

                        </h2>
                    </div>

                    <div class="card-body">
                        <?php if($categorias->isEmpty() || $unidades->isEmpty()): ?>
                            <div class="alert alert-warning">
                                Registra una
                                <a href="<?php echo e(route('catalogos.index', ['catalogo' => 'categorias'])); ?>">categoría activa</a>
                                y una
                                <a href="<?php echo e(route('catalogos.index', ['catalogo' => 'unidades'])); ?>">unidad activa</a>
                                para continuar.
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e($producto
                            ? route('productos.update', ['id' => $producto->id])
                            : route('productos.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <?php if($producto): ?>
                                <?php echo method_field('PUT'); ?>
                            <?php endif; ?>

                            <?php $__currentLoopData = $campos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo => [$etiqueta, $tipo, $maximo, $ejemplo]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mb-3">
                                    <label for="<?php echo e($campo); ?>" class="form-label"><?php echo e($etiqueta); ?></label>
                                    <input
                                        id="<?php echo e($campo); ?>"
                                        name="<?php echo e($campo); ?>"
                                        type="<?php echo e($tipo); ?>"
                                        class="form-control <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        value="<?php echo e(old($campo, $producto?->{$campo} ?? ($campo === 'stock_minimo' ? 0 : ''))); ?>"
                                        placeholder="<?php echo e($ejemplo); ?>"
                                        <?php if($maximo): ?> maxlength="<?php echo e($maximo); ?>" <?php endif; ?>
                                        <?php if($campo === 'precio_venta'): ?> min="0.01" step="0.01" <?php endif; ?>
                                        <?php if($campo === 'stock_minimo'): ?> min="0" step="1" <?php endif; ?>
                                        <?php if($campo !== 'codigo_barras'): ?> required <?php endif; ?>
                                    >
                                    <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php $__currentLoopData = [
                                'categoria_id' => ['Categoría', $categorias],
                                'unidad_id' => ['Unidad de venta', $unidades],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo => [$etiqueta, $opciones]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mb-3">
                                    <label for="<?php echo e($campo); ?>" class="form-label"><?php echo e($etiqueta); ?></label>
                                    <select id="<?php echo e($campo); ?>" name="<?php echo e($campo); ?>"
                                            class="form-select <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                        <option value="">Selecciona una opción</option>
                                        <?php $__currentLoopData = $opciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($opcion->id); ?>"
                                                <?php if((string) old($campo, $producto?->{$campo}) === (string) $opcion->id): echo 'selected'; endif; ?>>
                                                <?php echo e($opcion->nombre); ?><?php echo e($opcion->activo ? '' : ' (inactivo)'); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php $__currentLoopData = [
                                'control_vencimiento' => ['Controlar vencimiento', 0],
                                'activo' => ['Producto activo', 1],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo => [$etiqueta, $valorInicial]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <input type="hidden" name="<?php echo e($campo); ?>" value="0">
                                <div class="form-check mb-2">
                                    <input type="checkbox" id="<?php echo e($campo); ?>" name="<?php echo e($campo); ?>"
                                           class="form-check-input <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           value="1"
                                           <?php if((int) old($campo, $producto?->{$campo} ?? $valorInicial) === 1): echo 'checked'; endif; ?>>
                                    <label for="<?php echo e($campo); ?>" class="form-check-label"><?php echo e($etiqueta); ?></label>
                                    <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <div class="d-flex gap-2 mt-4">
                                <button class="btn btn-primary" type="submit"
                                        <?php if($categorias->isEmpty() || $unidades->isEmpty()): echo 'disabled'; endif; ?>>
                                    <?php echo e($producto ? 'Guardar cambios' : 'Registrar producto'); ?>

                                </button>

                                <?php if($producto): ?>
                                    <a class="btn btn-outline-secondary" href="<?php echo e(route('productos.index')); ?>">
                                        Cancelar
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        <?php endif; ?>

        <div class="<?php echo e($puedeEditar ? 'col-12 col-xl-8' : 'col-12'); ?>">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <form method="GET" action="<?php echo e(route('productos.index')); ?>" class="d-flex gap-2">
                        <label for="buscar" class="visually-hidden">Buscar productos</label>
                        <input id="buscar" name="buscar" type="search" class="form-control"
                               maxlength="150" value="<?php echo e($busqueda); ?>"
                               placeholder="Buscar por nombre, código o código de barras">
                        <button type="submit" class="btn btn-outline-primary">Buscar</button>
                        <?php if($busqueda !== ''): ?>
                            <a class="btn btn-outline-secondary" href="<?php echo e(route('productos.index')); ?>">
                                Limpiar
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Categoría</th>
                                <th scope="col">Unidad</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Estado</th>
                                <?php if($puedeEditar): ?>
                                    <th scope="col">Acciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($fila->sku); ?></td>
                                    <td><?php echo e($fila->nombre); ?></td>
                                    <td><?php echo e($fila->categoria); ?></td>
                                    <td><?php echo e($fila->unidad); ?></td>
                                    <td>S/ <?php echo e($fila->precio_venta); ?></td>
                                    <td>
                                        <span class="badge <?php echo e($fila->activo ? 'text-bg-success' : 'text-bg-secondary'); ?>">
                                            <?php echo e($fila->activo ? 'Activo' : 'Inactivo'); ?>

                                        </span>
                                    </td>
                                    <?php if($puedeEditar): ?>
                                        <td>
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="<?php echo e(route('productos.index', ['editar' => $fila->id, 'buscar' => $busqueda])); ?>">
                                                Editar
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="<?php echo e($puedeEditar ? 7 : 6); ?>" class="text-center text-secondary py-4">
                                        <?php echo e($busqueda === '' ? 'Todavía no hay productos registrados.' : 'No se encontraron productos.'); ?>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($productos->hasPages()): ?>
                    <div class="card-footer">
                        <?php echo e($productos->links('pagination::bootstrap-5')); ?>

                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/productos/index.blade.php ENDPATH**/ ?>