<?php $__env->startSection('titulo', 'Facturas'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-pagina h3 mb-0"><i class="bi bi-receipt me-1"></i> Facturas</h1>
    <a href="<?php echo e(route('facturas.create')); ?>" class="btn btn-queso"><i class="bi bi-plus-circle"></i> Nueva venta</a>
</div>

<table class="table table-hover align-middle shadow-sm">
    <thead>
        <tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Forma de pago</th><th class="text-end">Total</th><th></th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $facturas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($f->Nmr_factura); ?></td>
                <td><?php echo e($f->Fecha_facturacion->format('d/m/Y')); ?></td>
                <td><?php echo e($f->cliente->Nombres); ?> <?php echo e($f->cliente->Apellidos); ?></td>
                <td><?php echo e($f->formaPago->Descripcion_formapago); ?></td>
                <td class="text-end"><?php echo e(config('facturacion.moneda')); ?> <?php echo e(number_format($f->total_factura, 2)); ?></td>
                <td class="text-nowrap"><a href="<?php echo e(route('facturas.show', $f)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Ver</a>
                    <a href="<?php echo e(route('facturas.pdf', $f)); ?>" class="btn btn-sm btn-outline-danger" title="PDF"><i class="bi bi-file-earmark-pdf"></i></a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted">Aún no hay facturas.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($facturas->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/facturas/index.blade.php ENDPATH**/ ?>