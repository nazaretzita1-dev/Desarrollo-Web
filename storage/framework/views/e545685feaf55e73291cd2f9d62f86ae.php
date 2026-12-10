<?php $__env->startSection('titulo', 'Devoluciones'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-pagina h3 mb-0"><i class="bi bi-arrow-counterclockwise me-1"></i> Devoluciones</h1>
    <a href="<?php echo e(route('devoluciones.create')); ?>" class="btn btn-queso"><i class="bi bi-plus-circle"></i> Registrar devolución</a>
</div>

<table class="table table-hover align-middle shadow-sm">
    <thead>
        <tr><th>Fecha</th><th>Factura</th><th>Artículo</th><th class="text-end">Cantidad</th><th>Motivo</th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $devoluciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($d->Fecha_devolucion->format('d/m/Y')); ?></td>
                <td><a href="<?php echo e(route('facturas.show', $d->cod_detallefactura)); ?>"><?php echo e($d->cod_detallefactura); ?></a></td>
                <td><?php echo e($d->descripcion); ?></td>
                <td class="text-end"><?php echo e($d->cantidad); ?></td>
                <td><?php echo e($d->Motivo); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted">No hay devoluciones registradas.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($devoluciones->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/devoluciones/index.blade.php ENDPATH**/ ?>