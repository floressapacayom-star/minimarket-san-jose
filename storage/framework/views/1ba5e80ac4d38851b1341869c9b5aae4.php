<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Panel principal'); ?> | <?php echo e(config('negocio.nombre')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <?php
        $rol = request()->attributes->get('rol_codigo', '');
        $rolesInternos = ['ADMINISTRADOR', 'CAJERO', 'ALMACENERO'];
        $rolesAbastecimiento = ['ADMINISTRADOR', 'ALMACENERO'];

        $secciones = [
            'GESTIÓN COMERCIAL' => [
                [
                    'texto' => 'Panel principal',
                    'icono' => 'bi-speedometer2',
                    'ruta' => 'dashboard',
                    'parametros' => [],
                    'activa' => request()->routeIs('dashboard'),
                    'roles' => $rolesInternos,
                ],
            ],
            'ABASTECIMIENTO' => [[
                'texto' => 'Compras',
                'icono' => 'bi-bag-check',
                'ruta' => 'compras.index',
                'parametros' => [],
                'activa' => request()->routeIs('compras.*'),
                'roles' => $rolesAbastecimiento,
            ]],
            'VENTAS' => [[
                'texto' => 'Punto de venta',
                'icono' => 'bi-cart-check',
                'ruta' => 'pos.index',
                'parametros' => [],
                'activa' => request()->routeIs('pos.index'),
                'roles' => ['CAJERO'],
            ]],
            'CLIENTES' => [[
                'texto' => 'Clientes',
                'icono' => 'bi-people',
                'ruta' => 'clientes.index',
                'parametros' => [],
                'activa' => request()->routeIs('clientes.*'),
                'roles' => ['ADMINISTRADOR', 'CAJERO'],
            ]],
            'ADMINISTRACIÓN' => [[
                'texto' => 'Control administrativo',
                'icono' => 'bi-shield-check',
                'ruta' => 'administracion.control',
                'parametros' => [],
                'activa' => request()->routeIs('administracion.*'),
                'roles' => ['ADMINISTRADOR'],
            ], [
                'texto' => 'Usuarios y permisos',
                'icono' => 'bi-person-gear',
                'ruta' => 'usuarios.index',
                'parametros' => [],
                'activa' => request()->routeIs('usuarios.*'),
                'roles' => ['ADMINISTRADOR'],
            ]],
            'REPORTES' => [[
                'texto' => 'Reporte de ventas',
                'icono' => 'bi-bar-chart',
                'ruta' => 'ventas.reporte',
                'parametros' => [],
                'activa' => request()->routeIs('ventas.reporte'),
                'roles' => ['ADMINISTRADOR'],
            ]],
            'HISTORIAL' => [[
                'texto' => 'Historial de ventas',
                'icono' => 'bi-receipt',
                'ruta' => 'ventas.historial',
                'parametros' => [],
                'activa' => request()->routeIs('ventas.historial', 'pos.ticket'),
                'roles' => ['ADMINISTRADOR', 'CAJERO'],
            ]],
            'CAJA' => [[
                'texto' => 'Caja y arqueo',
                'icono' => 'bi-cash-stack',
                'ruta' => 'caja.index',
                'parametros' => [],
                'activa' => request()->routeIs('caja.*'),
                'roles' => ['ADMINISTRADOR', 'CAJERO'],
            ]],
            'INVENTARIO' => [[
                'texto' => 'Inventario inicial',
                'icono' => 'bi-box-arrow-in-down',
                'ruta' => 'inventario.inicial',
                'parametros' => [],
                'activa' => request()->routeIs('inventario.inicial'),
                'roles' => ['ADMINISTRADOR'],
            ], [
                'texto' => 'Valorización',
                'icono' => 'bi-calculator',
                'ruta' => 'inventario.valorizacion',
                'parametros' => [],
                'activa' => request()->routeIs('inventario.valorizacion'),
                'roles' => ['ADMINISTRADOR', 'ALMACENERO'],
            ], [
                'texto' => 'Existencias y Kardex',
                'icono' => 'bi-boxes',
                'ruta' => 'inventario.index',
                'parametros' => [],
                'activa' => request()->routeIs('inventario.index', 'inventario.kardex'),
                'roles' => $rolesAbastecimiento,
            ]],
            'CATÁLOGOS' => [
                [
                    'texto' => 'Categorías',
                    'icono' => 'bi-tags',
                    'ruta' => 'catalogos.index',
                    'parametros' => ['catalogo' => 'categorias'],
                    'activa' => request()->route('catalogo') === 'categorias',
                    'roles' => ['ADMINISTRADOR'],
                ],
                [
                    'texto' => 'Unidades de venta',
                    'icono' => 'bi-rulers',
                    'ruta' => 'catalogos.index',
                    'parametros' => ['catalogo' => 'unidades'],
                    'activa' => request()->route('catalogo') === 'unidades',
                    'roles' => ['ADMINISTRADOR'],
                ],
                [
                    'texto' => 'Productos',
                    'icono' => 'bi-box-seam',
                    'ruta' => 'productos.index',
                    'parametros' => [],
                    'activa' => request()->routeIs('productos.*'),
                    'roles' => $rolesAbastecimiento,
                ],
                [
                    'texto' => 'Proveedores',
                    'icono' => 'bi-truck',
                    'ruta' => 'proveedores.index',
                    'parametros' => [],
                    'activa' => request()->routeIs('proveedores.*'),
                    'roles' => $rolesAbastecimiento,
                ],
            ],
        ];
    ?>

    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button class="nav-link border-0 bg-transparent" type="button"
                                data-lte-toggle="sidebar" aria-label="Mostrar u ocultar menú">
                            <i class="bi bi-list fs-4" aria-hidden="true"></i>
                        </button>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="<?php echo e(route('dashboard')); ?>" class="nav-link">Inicio</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item d-none d-md-block">
                        <span class="nav-link">
                            <?php echo e(auth()->user()->name); ?> · <?php echo e(ucfirst(strtolower($rol))); ?>

                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>
                                Salir
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="<?php echo e(route('dashboard')); ?>" class="brand-link">
                    <i class="bi bi-shop brand-icon" aria-hidden="true"></i>
                    <span class="brand-text">San José</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-3" aria-label="Menú principal">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview"
                        data-accordion="false">
                        <?php $__currentLoopData = $secciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $titulo => $opciones): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $visibles = array_filter(
                                    $opciones,
                                    fn ($opcion) => in_array($rol, $opcion['roles'], true)
                                );
                            ?>

                            <?php if($visibles): ?>
                                <li class="nav-header"><?php echo e($titulo); ?></li>

                                <?php $__currentLoopData = $visibles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="nav-item">
                                        <a href="<?php echo e(route($opcion['ruta'], $opcion['parametros'])); ?>"
                                           class="nav-link <?php echo e($opcion['activa'] ? 'active' : ''); ?>"
                                           <?php if($opcion['activa']): ?> aria-current="page" <?php endif; ?>>
                                            <i class="nav-icon bi <?php echo e($opcion['icono']); ?>" aria-hidden="true"></i>
                                            <p><?php echo e($opcion['texto']); ?></p>
                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-sm-7">
                            <h1 class="h4 mb-0"><?php echo $__env->yieldContent('page_title', 'Panel principal'); ?></h1>
                        </div>

                        <div class="col-sm-5">
                            <ol class="breadcrumb float-sm-end mb-0 d-print-none">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo e(route('dashboard')); ?>">Inicio</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <?php echo $__env->yieldContent('page_title', 'Panel principal'); ?>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success" role="alert"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Gestión comercial</div>
            <strong><?php echo e(config('negocio.nombre')); ?> &copy; <?php echo e(date('Y')); ?></strong>
        </footer>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/layouts/app.blade.php ENDPATH**/ ?>