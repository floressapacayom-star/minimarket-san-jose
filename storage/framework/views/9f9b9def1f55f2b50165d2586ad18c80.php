<?php $__env->startSection('title', 'Usuarios'); ?>
<?php $__env->startSection('page_title', 'Usuarios y permisos'); ?>

<?php $__env->startSection('content'); ?>
<?php if($errors->any()): ?>
    <div class="alert alert-danger" role="alert">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<?php ($propia = $editado && (int) $editado->id === (int) auth()->id()); ?>
<form class="card card-body mb-3" action="<?php echo e($editado ? route('usuarios.update', $editado->id) : route('usuarios.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php if($editado): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>
    <h2 class="h5"><?php echo e($editado ? 'Editar usuario' : 'Nuevo usuario'); ?></h2>
    <div class="row g-3 mb-3">
        <label class="col-md-6">Nombre
            <input name="name" class="form-control" maxlength="255" value="<?php echo e(old('name', $editado?->name)); ?>" required>
        </label>
        <label class="col-md-6">Correo electrónico
            <input name="email" class="form-control" type="email" maxlength="255" value="<?php echo e(old('email', $editado?->email)); ?>" required>
        </label>
        <?php if($propia): ?>
            <input name="role_id" type="hidden" value="<?php echo e($editado->role_id); ?>">
            <input name="activo" type="hidden" value="1">
            <p class="col-12 mb-0">Tu cuenta mantiene el rol Administrador y el estado activo.</p>
        <?php else: ?>
            <label class="col-md-6">Rol
                <select name="role_id" class="form-select" required>
                    <option value="">Selecciona un rol</option>
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($rol->id); ?>" <?php if((string) old('role_id', $editado?->role_id) === (string) $rol->id): echo 'selected'; endif; ?>><?php echo e($rol->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="col-md-6">Estado
                <select name="activo" class="form-select" required>
                    <option value="1" <?php if((string) old('activo', $editado?->activo ?? 1) === '1'): echo 'selected'; endif; ?>>Activo</option>
                    <option value="0" <?php if((string) old('activo', $editado?->activo ?? 1) === '0'): echo 'selected'; endif; ?>>Inactivo</option>
                </select>
            </label>
        <?php endif; ?>
        <label class="col-md-6">Contraseña <?php echo e($editado ? '(opcional)' : ''); ?>

            <input name="password" class="form-control" type="password" autocomplete="new-password" minlength="12" maxlength="72" <?php if(!$editado): echo 'required'; endif; ?>>
        </label>
        <label class="col-md-6">Confirmar contraseña
            <input name="password_confirmation" class="form-control" type="password" autocomplete="new-password" <?php if(!$editado): echo 'required'; endif; ?>>
        </label>
    </div>
    <div>
        <button class="btn btn-primary">Guardar usuario</button>
        <?php if($editado): ?>
            <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-outline-secondary">Cancelar edición</a>
        <?php endif; ?>
    </div>
</form>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acción</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($usuario->name); ?></td><td><?php echo e($usuario->email); ?></td><td><?php echo e($usuario->rol ?? 'Sin rol'); ?></td>
                    <td><?php echo e($usuario->activo ? 'Activo' : 'Inactivo'); ?></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('usuarios.index', ['editar' => $usuario->id])); ?>">Editar</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php echo e($usuarios->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/usuarios/index.blade.php ENDPATH**/ ?>