<?php $__env->startSection('titulo', 'Nueva venta'); ?>

<?php $__env->startSection('contenido'); ?>
<?php
    $moneda = config('facturacion.moneda');
    $tasa = (float) config('facturacion.iva');
?>
<h1 class="titulo-pagina h3 mb-3"><i class="bi bi-cart-plus me-1"></i> Nueva venta (factura)</h1>

<form method="POST" action="<?php echo e(route('facturas.store')); ?>" id="formVenta">
    <?php echo csrf_field(); ?>
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card card-body mb-3">
                <h2 class="h6 fw-bold"><i class="bi bi-person-badge me-1"></i> Datos de la venta</h2>
                <div class="row g-3">
                    <div class="col-md-6">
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
                    <div class="col-md-6">
                        <label class="form-label">Forma de pago</label>
                        <select name="cod_formapago" class="form-select" required>
                            <?php $__currentLoopData = $formasPago; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($fp->id_formapago); ?>" <?php if(old('cod_formapago') == $fp->id_formapago): echo 'selected'; endif; ?>><?php echo e($fp->Descripcion_formapago); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="Fecha_facturacion" class="form-control" required value="<?php echo e(old('Fecha_facturacion', now()->toDateString())); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Empleado</label>
                        <input type="text" name="Nombre_empleado" maxlength="30" class="form-control" required value="<?php echo e(old('Nombre_empleado', auth()->user()->name)); ?>">
                    </div>
                </div>
            </div>

            <div class="card card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-basket me-1"></i> Artículos</h2>
                    <button type="button" id="agregar" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus-lg"></i> Agregar línea</button>
                </div>
                <table class="table align-middle mb-0" id="lineas">
                    <thead>
                        <tr><th>Artículo</th><th style="width:110px">Cantidad</th><th class="text-end" style="width:120px">P. unit.</th><th class="text-end" style="width:120px">Importe</th><th style="width:50px"></th></tr>
                    </thead>
                    <tbody>
                        <?php for($i = 0; $i < 3; $i++): ?>
                            <tr>
                                <td>
                                    <select name="items[<?php echo e($i); ?>][articulo]" class="form-select articulo">
                                        <option value="">— seleccione —</option>
                                        <?php $__currentLoopData = $articulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($a->id_articulo); ?>" data-precio="<?php echo e($a->precio_venta); ?>" data-stock="<?php echo e($a->stock); ?>"
                                                <?php if(old("items.$i.articulo") == $a->id_articulo): echo 'selected'; endif; ?>>
                                                <?php echo e($a->descripcion); ?> (stock <?php echo e($a->stock); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </td>
                                <td><input type="number" min="1" name="items[<?php echo e($i); ?>][cantidad]" value="<?php echo e(old("items.$i.cantidad")); ?>" class="form-control cantidad"></td>
                                <td class="text-end precio">—</td>
                                <td class="text-end importe">—</td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger quitar" title="Quitar"><i class="bi bi-x-lg"></i></button></td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
                <div class="text-danger small mt-2 d-none" id="avisoStock"><i class="bi bi-exclamation-triangle"></i> <span></span></div>
            </div>
        </div>

        
        <div class="col-xl-4">
            <div class="totales-venta position-sticky" style="top: 80px">
                <h2 class="h6 text-uppercase mb-3" style="color: var(--queso)"><i class="bi bi-calculator me-1"></i> Resumen de facturación</h2>
                <div class="fila"><span>Subtotal</span><span id="subtotal"><?php echo e($moneda); ?> 0.00</span></div>
                <div class="fila"><span>IGV (<?php echo e(number_format($tasa * 100, 0)); ?>%)</span><span id="igv"><?php echo e($moneda); ?> 0.00</span></div>
                <div class="fila total"><span>TOTAL</span><span id="total"><?php echo e($moneda); ?> 0.00</span></div>
                <button class="btn btn-queso w-100 mt-3 py-2"><i class="bi bi-check2-circle"></i> Emitir factura</button>
                <a href="<?php echo e(route('facturas.index')); ?>" class="btn btn-link text-white-50 w-100">Cancelar</a>
                <p class="small text-white-50 mb-0">Al emitir se descuenta el stock de cada artículo y se podrá descargar el PDF.</p>
            </div>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const tasa = <?php echo e($tasa); ?>, moneda = <?php echo json_encode($moneda, 15, 512) ?>;
    const tbody = document.querySelector('#lineas tbody');
    const fmt = n => moneda + ' ' + n.toFixed(2);
    let siguiente = tbody.rows.length;

    function recalcular() {
        let subtotal = 0, avisos = [];
        tbody.querySelectorAll('tr').forEach(tr => {
            const op = tr.querySelector('.articulo').selectedOptions[0];
            const cant = parseInt(tr.querySelector('.cantidad').value) || 0;
            const precio = op && op.dataset.precio ? parseFloat(op.dataset.precio) : 0;
            const importe = precio * cant;
            tr.querySelector('.precio').textContent = precio ? fmt(precio) : '—';
            tr.querySelector('.importe').textContent = importe ? fmt(importe) : '—';
            const sinStock = op && op.dataset.stock && cant > parseInt(op.dataset.stock);
            tr.querySelector('.cantidad').classList.toggle('is-invalid', !!sinStock);
            if (sinStock) avisos.push(op.textContent.trim());
            subtotal += importe;
        });
        const igv = Math.round(subtotal * tasa * 100) / 100;
        document.getElementById('subtotal').textContent = fmt(subtotal);
        document.getElementById('igv').textContent = fmt(igv);
        document.getElementById('total').textContent = fmt(subtotal + igv);
        const aviso = document.getElementById('avisoStock');
        aviso.classList.toggle('d-none', !avisos.length);
        aviso.querySelector('span').textContent = 'Cantidad mayor al stock: ' + avisos.join(', ');
    }

    tbody.addEventListener('input', recalcular);
    tbody.addEventListener('change', recalcular);
    tbody.addEventListener('click', e => {
        const btn = e.target.closest('.quitar');
        if (!btn) return;
        const tr = btn.closest('tr');
        if (tbody.rows.length > 1) tr.remove();
        else { tr.querySelector('.articulo').selectedIndex = 0; tr.querySelector('.cantidad').value = ''; }
        recalcular();
    });

    // Agrega una línea nueva copiando la primera y renumerando los campos
    document.getElementById('agregar').addEventListener('click', () => {
        const nueva = tbody.querySelector('tr').cloneNode(true);
        nueva.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/items\[\d+\]/, `items[${siguiente}]`);
            if (el.tagName === 'SELECT') el.selectedIndex = 0; else { el.value = ''; el.classList.remove('is-invalid'); }
        });
        tbody.appendChild(nueva);
        siguiente++;
        recalcular();
    });

    recalcular();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/facturas/create.blade.php ENDPATH**/ ?>