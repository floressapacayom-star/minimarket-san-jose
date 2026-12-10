<?php $__env->startSection('title', 'Kardex'); ?>
<?php $__env->startSection('page_title', 'Kardex por lote'); ?>

<?php $__env->startSection('content'); ?>
    <a class="btn btn-outline-secondary mb-3" href="<?php echo e(route('inventario.index', ['buscar' => $lote->sku])); ?>">Volver a
        Inventario</a>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <?php if(request()->attributes->get('rol_codigo') === 'ADMINISTRADOR'): ?>
        <section class="card card-body mb-3">
            <h2 class="h5">Ajustar lote <?php echo e($lote->codigo); ?></h2>
            <p>Saldo registrado <strong><?php echo e($lote->cantidad_disponible); ?></strong></p>
            <form id="ajuste-lote" method="POST" action="<?php echo e(route('inventario.ajuste', $lote->id)); ?>"
                onsubmit="return confirm('¿Confirmar el ajuste de inventario?')">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="solicitud" value="<?php echo e(\Illuminate\Support\Str::uuid()); ?>">
                <input type="hidden" name="saldo_visto" value="<?php echo e($lote->cantidad_disponible); ?>">
                <input type="hidden" name="ultimo_movimiento" value="<?php echo e($lote->ultimo_movimiento); ?>">
                <div class="row g-2 align-items-end">
                    <label class="col-md-3">Tipo de ajuste
                        <select class="form-select" name="tipo" required>
                            <option value="CONTEO" <?php if(old('tipo') === 'CONTEO'): echo 'selected'; endif; ?>>Conteo físico</option>
                            <option value="MERMA" <?php if(old('tipo') === 'MERMA'): echo 'selected'; endif; ?>>Merma</option>
                        </select>
                    </label>
                    <label class="col-md-3"><span id="etiqueta-cantidad">Total contado en el lote</span>
                        <input class="form-control" name="cantidad" type="number" min="0" step="1" max="4294967295" required>
                    </label>
                    <label class="col-md-6">Motivo
                        <input class="form-control" name="motivo" maxlength="250" value="<?php echo e(old('motivo')); ?>" required>
                    </label>
                </div>
                <p class="small text-secondary mt-2">Para conteo, introduce el total que contaste. Para merma, introduce las
                    unidades que vas a retirar.</p>
                <p id="resultado-ajuste" class="fw-semibold" aria-live="polite"></p><button class="btn btn-primary">Registrar
                    ajuste</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="card shadow-sm">
        <div class="card-header">
            <h2 class="h5 mb-2"><?php echo e($lote->nombre); ?> · <?php echo e($lote->codigo); ?></h2>
            <p class="mb-0">Existencias del lote <strong><?php echo e($lote->cantidad_disponible); ?></strong></p>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Fecha (Perú)</th>
                        <th scope="col">Movimiento</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Saldo posterior</th>
                        <th scope="col">Operador</th>
                        <th scope="col">Referencia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movimiento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e(\Illuminate\Support\Carbon::parse($movimiento->fecha_at, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i')); ?>

                            </td>
                            <td><?php echo e($movimiento->tipo === 'COMPRA' ? 'Entrada por compra' : ($movimiento->tipo === 'VENTA' ? 'Salida por venta' : $movimiento->tipo)); ?>

                            </td>
                            <td><?php echo e($movimiento->cantidad_delta > 0 ? '+' : ''); ?><?php echo e($movimiento->cantidad_delta); ?></td>
                            <td><?php echo e($movimiento->saldo_posterior); ?></td>
                            <td><?php echo e($movimiento->operador); ?></td>
                            <td>
                                <?php if($movimiento->compra_id): ?>
                                    <a href="<?php echo e(route('compras.show', $movimiento->compra_id)); ?>"><?php echo e($movimiento->referencia); ?></a>
                                <?php elseif($movimiento->tipo_ajuste): ?>
                                    <?php echo e(match ($movimiento->tipo_ajuste) { 'MERMA' => 'Merma', 'INICIAL' => 'Inventario inicial', default => 'Conteo físico'}); ?>

                                    · <?php echo e($movimiento->motivo_ajuste); ?>

                                <?php elseif($movimiento->folio_devolucion): ?>
                                    Devolución de <?php echo e($movimiento->folio_devolucion); ?>

                                <?php elseif($movimiento->venta_id): ?>
                                    <?php echo e($movimiento->folio); ?>

                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6">No hay movimientos para este lote.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($movimientos->hasPages()): ?>
            <div class="card-footer"><?php echo e($movimientos->links('pagination::bootstrap-5')); ?></div>
        <?php endif; ?>
    </section>
    <?php $__env->startPush('scripts'); ?>
        <script>
            const ajuste = document.getElementById('ajuste-lote');
            if (ajuste) {
                const tipo = ajuste.elements.tipo;
                const cantidad = ajuste.elements.cantidad;
                const saldo = Number(ajuste.elements.saldo_visto.value);
                const etiqueta = document.getElementById('etiqueta-cantidad');
                const resultado = document.getElementById('resultado-ajuste');

                function mostrarAjuste() {
                    const esMerma = tipo.value === 'MERMA';
                    etiqueta.textContent = esMerma ? 'Unidades a retirar' : 'Total contado en el lote';
                    cantidad.min = esMerma ? 1 : 0;
                    cantidad.max = esMerma ? saldo : 4294967295;
                    if (cantidad.value === '') {
                        resultado.textContent = '';
                        return;
                    }
                    const unidades = Number(cantidad.value);
                    const nuevo = esMerma ? saldo - unidades : unidades;
                    const diferencia = nuevo - saldo;
                    if (!Number.isInteger(unidades) || unidades < Number(cantidad.min) ||
                        unidades > Number(cantidad.max) || diferencia < -2147483648 || diferencia > 2147483647) {
                        resultado.textContent = 'La cantidad está fuera del rango permitido.';
                    } else if (diferencia === 0) {
                        resultado.textContent = 'El conteo coincide con el saldo. No hace falta registrar un ajuste.';
                    } else {
                        const signo = diferencia > 0 ? '+' : '';
                        resultado.textContent = `Saldo final: ${nuevo} · Movimiento en Kardex: ${signo}${diferencia}`;
                    }
                }

                tipo.addEventListener('change', () => {
                    cantidad.value = '';
                    mostrarAjuste();
                });
                cantidad.addEventListener('input', mostrarAjuste);
                mostrarAjuste();
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\MarketSanJose\resources\views/inventario/kardex.blade.php ENDPATH**/ ?>