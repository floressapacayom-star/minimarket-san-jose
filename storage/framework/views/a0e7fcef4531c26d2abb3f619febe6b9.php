

<?php $__env->startSection('title', 'Proveedores'); ?>
<?php $__env->startSection('page_title', 'Proveedores'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row g-4">
        <?php if($puedeEditar): ?>
            <div class="col-12 col-xl-4">
                <section class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h2 class="card-title fw-bold">
                            <?php echo e($proveedor ? 'Editar proveedor' : 'Nuevo proveedor'); ?>

                        </h2>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="<?php echo e($proveedor
                            ? route('proveedores.update', ['id' => $proveedor->id])
                            : route('proveedores.store')); ?>">
                            <?php echo csrf_field(); ?>

                            <?php if($proveedor): ?>
                                <?php echo method_field('PUT'); ?>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="tipo_documento" class="form-label">Tipo de documento</label>
                                <select id="tipo_documento" name="tipo_documento"
                                        class="form-select <?php $__errorArgs = ['tipo_documento'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <?php $__currentLoopData = ['RUC' => 'RUC', 'DNI' => 'DNI', 'OTRO' => 'Otro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $valor => $texto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($valor); ?>"
                                            <?php if(old('tipo_documento', $proveedor?->tipo_documento ?? 'RUC') === $valor): echo 'selected'; endif; ?>>
                                            <?php echo e($texto); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['tipo_documento'];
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

                            <?php $__currentLoopData = [
                                'numero_documento' => ['Número de documento', 'text', 20, true],
                                'razon_social' => ['Razón social o nombre', 'text', 150, true],
                                'telefono' => ['Teléfono (opcional)', 'tel', 30, false],
                                'email' => ['Correo electrónico (opcional)', 'email', 150, false],
                                'direccion' => ['Dirección (opcional)', 'text', 200, false],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo => [$etiqueta, $tipo, $maximo, $obligatorio]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mb-3">
                                    <label for="<?php echo e($campo); ?>" class="form-label"><?php echo e($etiqueta); ?></label>
                                    <input id="<?php echo e($campo); ?>" name="<?php echo e($campo); ?>" type="<?php echo e($tipo); ?>"
                                           class="form-control <?php $__errorArgs = [$campo];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           maxlength="<?php echo e($maximo); ?>"
                                           value="<?php echo e(old($campo, $proveedor?->{$campo})); ?>"
                                           <?php if($obligatorio): ?> required <?php endif; ?>>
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

                            <div class="mb-3">
                                <label for="activo" class="form-label">Estado</label>
                                <select id="activo" name="activo"
                                        class="form-select <?php $__errorArgs = ['activo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <option value="1" <?php if((int) old('activo', $proveedor?->activo ?? 1) === 1): echo 'selected'; endif; ?>>
                                        Activo
                                    </option>
                                    <option value="0" <?php if((int) old('activo', $proveedor?->activo ?? 1) === 0): echo 'selected'; endif; ?>>
                                        Inactivo
                                    </option>
                                </select>
                                <?php $__errorArgs = ['activo'];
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

                            <button class="btn btn-primary" type="submit">
                                <?php echo e($proveedor ? 'Guardar cambios' : 'Registrar proveedor'); ?>

                            </button>

                            <?php if($proveedor): ?>
                                <a class="btn btn-outline-secondary" href="<?php echo e(route('proveedores.index')); ?>">
                                    Cancelar
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </section>
            </div>
        <?php endif; ?>

        <div class="<?php echo e($puedeEditar ? 'col-12 col-xl-8' : 'col-12'); ?>">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <form action="<?php echo e(route('proveedores.index')); ?>" method="GET" class="d-flex flex-wrap gap-2">
                        <label for="buscar" class="visually-hidden">Buscar proveedor</label>
                        <input id="buscar" name="buscar" type="search" maxlength="150"
                               class="form-control flex-grow-1 w-auto" value="<?php echo e($busqueda); ?>"
                               placeholder="Buscar por nombre o documento">

                        <button class="btn btn-outline-primary" type="submit">Buscar</button>

                        <?php if($busqueda !== ''): ?>
                            <a class="btn btn-outline-secondary" href="<?php echo e(route('proveedores.index')); ?>">
                                Limpiar
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Documento</th>
                                <th scope="col">Proveedor</th>
                                <th scope="col">Contacto</th>
                                <th scope="col">Estado</th>
                                <?php if($puedeEditar): ?>
                                    <th scope="col">Acciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($fila->tipo_documento); ?> <?php echo e($fila->numero_documento); ?></td>
                                    <td>
                                        <?php echo e($fila->razon_social); ?>

                                        <?php if($fila->direccion): ?>
                                            <div class="text-secondary small"><?php echo e($fila->direccion); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div><?php echo e($fila->telefono ?? '—'); ?></div>
                                        <?php if($fila->email): ?>
                                            <div class="text-secondary small"><?php echo e($fila->email); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo e($fila->activo ? 'text-bg-success' : 'text-bg-secondary'); ?>">
                                            <?php echo e($fila->activo ? 'Activo' : 'Inactivo'); ?>

                                        </span>
                                    </td>
                                    <?php if($puedeEditar): ?>
                                        <td>
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="<?php echo e(route('proveedores.index', ['editar' => $fila->id, 'buscar' => $busqueda])); ?>">
                                                Editar
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="<?php echo e($puedeEditar ? 5 : 4); ?>" class="text-center text-secondary py-4">
                                        <?php echo e($busqueda === '' ? 'Todavía no hay proveedores registrados.' : 'No se encontraron proveedores.'); ?>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($proveedores->hasPages()): ?>
                    <div class="card-footer">
                        <?php echo e($proveedores->links('pagination::bootstrap-5')); ?>

                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/proveedores/index.blade.php ENDPATH**/ ?>