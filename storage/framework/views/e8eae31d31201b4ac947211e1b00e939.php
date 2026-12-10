<?php $__env->startSection('titulo', 'Dashboard'); ?>

<?php $__env->startSection('contenido'); ?>
<?php $moneda = config('facturacion.moneda'); ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <img src="<?php echo e(asset('img/logo.svg')); ?>" alt="Logo" width="64" height="64">
    <div>
        <h1 class="titulo-pagina h3 mb-0">Panel principal · Tienda de Quesos</h1>
        <p class="text-muted mb-0">Resumen de ventas e inventario</p>
    </div>
</div>


<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['Ventas de hoy', $moneda . ' ' . number_format($ventasHoy, 2), $facturasHoy . ' factura(s)', 'bi-cash-coin', '#198754'],
        ['Ventas del mes', $moneda . ' ' . number_format($ventasMes, 2), now()->locale('es')->translatedFormat('F Y'), 'bi-graph-up-arrow', '#0d6efd'],
        ['Clientes', $totalClientes, $totalProveedores . ' proveedor(es)', 'bi-people-fill', '#c98f1c'],
        ['Artículos', $totalArticulos, $stockBajo->count() . ' con stock bajo', 'bi-box-seam-fill', '#dc3545'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$titulo, $valor, $detalle, $icono, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card kpi p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="icono" style="background: <?php echo e($color); ?>1f; color: <?php echo e($color); ?>"><i class="bi <?php echo e($icono); ?>"></i></div>
                    <div>
                        <div class="text-muted small"><?php echo e($titulo); ?></div>
                        <div class="valor"><?php echo e($valor); ?></div>
                        <div class="small text-muted"><?php echo e($detalle); ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<h2 class="h6 text-uppercase text-muted mb-2">Accesos rápidos</h2>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['facturas.create', 'bi-cart-plus', 'Nueva venta'],
        ['facturas.index', 'bi-receipt', 'Facturas'],
        ['clientes.index', 'bi-people', 'Clientes'],
        ['articulos.index', 'bi-box-seam', 'Artículos'],
        ['proveedores.index', 'bi-truck', 'Proveedores'],
        ['consultas.index', 'bi-bar-chart-line', 'Consultas'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$ruta, $icono, $texto]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?php echo e(route($ruta)); ?>" class="acceso"><i class="bi <?php echo e($icono); ?>"></i><?php echo e($texto); ?></a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3 h-100">
            <h2 class="h6 fw-bold"><i class="bi bi-clock-history me-1 text-warning"></i> Últimas ventas</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $ultimasFacturas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a href="<?php echo e(route('facturas.show', $f)); ?>"><?php echo e($f->Nmr_factura); ?></a></td>
                            <td><?php echo e($f->Fecha_facturacion->format('d/m/Y')); ?></td>
                            <td><?php echo e($f->cliente->Nombres); ?> <?php echo e($f->cliente->Apellidos); ?></td>
                            <td class="text-end"><?php echo e($moneda); ?> <?php echo e(number_format($f->total_factura, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Aún no hay ventas. <a href="<?php echo e(route('facturas.create')); ?>">Registre la primera</a>.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3 h-100">
            <h2 class="h6 fw-bold"><i class="bi bi-exclamation-triangle me-1 text-danger"></i> Stock bajo (≤ <?php echo e(config('facturacion.umbral_stock_bajo')); ?>)</h2>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $stockBajo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <?php echo e($a->descripcion); ?>

                        <span>
                            <span class="badge bg-danger rounded-pill"><?php echo e($a->stock); ?></span>
                            <a href="<?php echo e(route('articulos.stock', $a)); ?>" class="btn btn-sm btn-outline-success ms-1" title="Reponer"><i class="bi bi-plus-lg"></i></a>
                        </span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="list-group-item text-muted px-0"><i class="bi bi-check2-circle text-success"></i> Todo el inventario está en buen nivel.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/dashboard/index.blade.php ENDPATH**/ ?>