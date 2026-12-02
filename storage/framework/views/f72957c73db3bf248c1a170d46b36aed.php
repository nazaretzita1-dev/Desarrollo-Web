<?php $__env->startSection('titulo', 'Factura ' . $factura->Nmr_factura); ?>

<?php $__env->startSection('contenido'); ?>
<?php
    $moneda = config('facturacion.moneda');
    $subtotal = $factura->total_factura - $factura->IVA;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Factura <?php echo e($factura->Nmr_factura); ?></h1>
    <a href="<?php echo e(route('devoluciones.create', ['factura' => $factura->Nmr_factura])); ?>" class="btn btn-outline-warning">Registrar devolución</a>
    <a href="<?php echo e(route('facturas.pdf', $factura)); ?>" class="btn btn-outline-danger">Descargar PDF</a>
</div>

<div class="card card-body bg-white mb-3">
    <div class="row">
        <div class="col-md-3"><strong>Fecha:</strong> <?php echo e($factura->Fecha_facturacion->format('d/m/Y')); ?></div>
        <div class="col-md-5"><strong>Cliente:</strong> <?php echo e($factura->cliente->Nombres); ?> <?php echo e($factura->cliente->Apellidos); ?> (<?php echo e($factura->cliente->Documento); ?>)</div>
        <div class="col-md-2"><strong>Pago:</strong> <?php echo e($factura->formaPago->Descripcion_formapago); ?></div>
        <div class="col-md-2"><strong>Empleado:</strong> <?php echo e($factura->Nombre_empleado); ?></div>
    </div>
</div>

<table class="table bg-white align-middle">
    <thead>
        <tr><th>Artículo</th><th class="text-end">Cantidad</th><th class="text-end">P. unitario</th><th class="text-end">Total</th></tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $factura->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($linea->articulo->descripcion); ?></td>
                <td class="text-end"><?php echo e($linea->cantidad); ?></td>
                <td class="text-end"><?php echo e($moneda); ?> <?php echo e(number_format($linea->precio_unitario, 2)); ?></td>
                <td class="text-end"><?php echo e($moneda); ?> <?php echo e(number_format($linea->total, 2)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="text-end">Subtotal</th><td class="text-end"><?php echo e($moneda); ?> <?php echo e(number_format($subtotal, 2)); ?></td></tr>
        <tr><th colspan="3" class="text-end">IVA</th><td class="text-end"><?php echo e($moneda); ?> <?php echo e(number_format($factura->IVA, 2)); ?></td></tr>
        <tr><th colspan="3" class="text-end">Total a pagar</th><td class="text-end fw-bold"><?php echo e($moneda); ?> <?php echo e(number_format($factura->total_factura, 2)); ?></td></tr>
    </tfoot>
</table>

<a href="<?php echo e(route('facturas.index')); ?>" class="btn btn-link">← Volver a facturas</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\ProyectoFinal\tienda-quesos\resources\views/facturas/show.blade.php ENDPATH**/ ?>