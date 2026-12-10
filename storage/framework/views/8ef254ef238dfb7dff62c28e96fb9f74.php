

<?php $__env->startSection('title', $titulo); ?>
<?php $__env->startSection('page_title', $titulo); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $idEdicion = (string) old('registro_id', request()->query('editar', ''));
        $registroEdicion = $registros->first(
            fn ($registro) => (string) $registro->id === $idEdicion
        );
        $maxCodigo = $catalogo === 'categorias' ? 20 : 12;
        $maxNombre = $catalogo === 'categorias' ? 80 : 60;
    ?>

    <nav class="nav nav-pills gap-2 mb-4" aria-label="Catálogos">
        <a class="nav-link <?php echo e($catalogo === 'categorias' ? 'active' : ''); ?>"
           href="<?php echo e(route('catalogos.index', ['catalogo' => 'categorias'])); ?>">
            Categorías
        </a>
        <a class="nav-link <?php echo e($catalogo === 'unidades' ? 'active' : ''); ?>"
           href="<?php echo e(route('catalogos.index', ['catalogo' => 'unidades'])); ?>">
            Unidades de venta
        </a>
    </nav>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3">
                    <h2 class="card-title fw-bold">
                        <?php echo e($registroEdicion ? 'Editar registro' : 'Nuevo registro'); ?>

                    </h2>
                </div>

                <div class="card-body">
                    <form method="POST" action="<?php echo e($registroEdicion
                        ? route('catalogos.update', ['catalogo' => $catalogo, 'id' => $registroEdicion->id])
                        : route('catalogos.store', ['catalogo' => $catalogo])); ?>">
                        <?php echo csrf_field(); ?>

                        <?php if($registroEdicion): ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="registro_id" value="<?php echo e($registroEdicion->id); ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="codigo" class="form-label">Código</label>
                            <input id="codigo" name="codigo"
                                   class="form-control <?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   maxlength="<?php echo e($maxCodigo); ?>"
                                   value="<?php echo e(old('codigo', $registroEdicion?->codigo)); ?>"
                                   placeholder="<?php echo e($catalogo === 'categorias' ? 'ABAR' : 'BOL'); ?>"
                                   required>
                            <?php $__errorArgs = ['codigo'];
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

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input id="nombre" name="nombre"
                                   class="form-control <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   maxlength="<?php echo e($maxNombre); ?>"
                                   value="<?php echo e(old('nombre', $registroEdicion?->nombre)); ?>"
                                   placeholder="<?php echo e($catalogo === 'categorias' ? 'Abarrotes' : 'Bolsa'); ?>"
                                   required>
                            <?php $__errorArgs = ['nombre'];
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
unset($__errorArgs, $__bag); ?>">
                                <option value="1" <?php if((int) old('activo', $registroEdicion?->activo ?? 1) === 1): echo 'selected'; endif; ?>>
                                    Activo
                                </option>
                                <option value="0" <?php if((int) old('activo', $registroEdicion?->activo ?? 1) === 0): echo 'selected'; endif; ?>>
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

                        <button type="submit" class="btn btn-primary">
                            <?php echo e($registroEdicion ? 'Guardar cambios' : 'Registrar'); ?>

                        </button>

                        <?php if($registroEdicion): ?>
                            <a class="btn btn-outline-secondary"
                               href="<?php echo e(route('catalogos.index', ['catalogo' => $catalogo])); ?>">
                                Cancelar
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-8">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3">
                    <h2 class="card-title fw-bold">Registros</h2>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Estado</th>
                                <th scope="col"><span class="visually-hidden">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($registro->codigo); ?></td>
                                    <td><?php echo e($registro->nombre); ?></td>
                                    <td>
                                        <span class="badge <?php echo e($registro->activo ? 'text-bg-success' : 'text-bg-secondary'); ?>">
                                            <?php echo e($registro->activo ? 'Activo' : 'Inactivo'); ?>

                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="<?php echo e(route('catalogos.index', ['catalogo' => $catalogo, 'editar' => $registro->id])); ?>">
                                            Editar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Todavía no hay registros en este catálogo.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/catalogos/index.blade.php ENDPATH**/ ?>