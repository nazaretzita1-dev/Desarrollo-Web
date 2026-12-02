<?php $__env->startSection('titulo', 'Nueva factura'); ?>

<?php $__env->startSection('contenido'); ?>
<h1 class="h3 mb-3">Nueva venta (factura)</h1>

<form method="POST" action="<?php echo e(route('facturas.store')); ?>" class="card card-body bg-white">
    <?php echo csrf_field(); ?>

    <div class="row g-3 mb-3">
        <div class="col-md-5">
            <label class="form-label">Cliente</label>
            <select name="cod_cliente" class="form-select" required>
                <option value="">Seleccione…</option>
                <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->Documento); ?>" <?php if(old('cod_cliente') === $c->Documento): echo 'selected'; endif; ?>>
                        <?php echo e($c->Apellidos); ?>, <?php echo e($c->Nombres); ?> (<?php echo e($c->Documento); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Forma de pago</label>
            <select name="cod_formapago" class="form-select" required>
                <?php $__currentLoopData = $formasPago; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($fp->id_formapago); ?>" <?php if(old('cod_formapago') == $fp->id_formapago): echo 'selected'; endif; ?>><?php echo e($fp->Descripcion_formapago); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Fecha</label>
            <input type="date" name="Fecha_facturacion" class="form-control" required value="<?php echo e(old('Fecha_facturacion', now()->toDateString())); ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Empleado</label>
            <input type="text" name="Nombre_empleado" maxlength="30" class="form-control" required value="<?php echo e(old('Nombre_empleado')); ?>">
        </div>
    </div>

    <h2 class="h6">Artículos</h2>
    <table class="table align-middle" id="lineas">
        <thead>
            <tr><th>Artículo</th><th style="width: 140px">Cantidad</th></tr>
        </thead>
        <tbody>
            <?php for($i = 0; $i < 5; $i++): ?>
                <tr>
                    <td>
                        <select name="items[<?php echo e($i); ?>][articulo]" class="form-select">
                            <option value="">— sin artículo —</option>
                            <?php $__currentLoopData = $articulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($a->id_articulo); ?>">
                                    <?php echo e($a->descripcion); ?> · stock <?php echo e($a->stock); ?> · <?php echo e(config('facturacion.moneda')); ?> <?php echo e(number_format($a->precio_venta, 2)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" min="1" name="items[<?php echo e($i); ?>][cantidad]" class="form-control">
                    </td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <button type="button" id="agregar" class="btn btn-outline-secondary btn-sm">+ Agregar línea</button>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-success">Emitir factura</button>
        <a href="<?php echo e(route('facturas.index')); ?>" class="btn btn-link">Cancelar</a>
    </div>
    <p class="form-text mt-2">El IVA (<?php echo e(number_format(config('facturacion.iva') * 100, 0)); ?>%) y los totales se calculan automáticamente al emitir.</p>
</form>

<script>
    // Clona la primera fila vacía para agregar más líneas, renumerando los campos.
    (function () {
        let siguiente = <?php echo e(5); ?>;
        document.getElementById('agregar').addEventListener('click', () => {
            const tbody = document.querySelector('#lineas tbody');
            const nueva = tbody.querySelector('tr').cloneNode(true);
            nueva.querySelectorAll('select, input').forEach(el => {
                el.name = el.name.replace(/items\[\d+\]/, `items[${siguiente}]`);
                if (el.tagName === 'SELECT') el.selectedIndex = 0; else el.value = '';
            });
            tbody.appendChild(nueva);
            siguiente++;
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\ProyectoFinal\tienda-quesos\resources\views/facturas/create.blade.php ENDPATH**/ ?>