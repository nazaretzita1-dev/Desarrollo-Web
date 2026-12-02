<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #ccc; padding: 6px; text-align: left; }
        .right { text-align: right; }
        .totales { width: 40%; margin-left: 60%; }
        .totales td { border: none; }
    </style>
</head>
<body>
    <?php
        $moneda = config('facturacion.moneda');
        $subtotal = $factura->total_factura - $factura->IVA;
    ?>

    <h1>Tienda de Quesos</h1>
    <p>
        <strong>Factura:</strong> <?php echo e($factura->Nmr_factura); ?><br>
        <strong>Fecha:</strong> <?php echo e($factura->Fecha_facturacion->format('d/m/Y')); ?><br>
        <strong>Cliente:</strong> <?php echo e($factura->cliente->Nombres); ?> <?php echo e($factura->cliente->Apellidos); ?> (<?php echo e($factura->cliente->Documento); ?>)<br>
        <strong>Forma de pago:</strong> <?php echo e($factura->formaPago->Descripcion_formapago); ?><br>
        <strong>Empleado:</strong> <?php echo e($factura->Nombre_empleado); ?>

    </p>

    <table>
        <thead>
            <tr><th>Artículo</th><th class="right">Cant.</th><th class="right">P. unit.</th><th class="right">Total</th></tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $factura->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($linea->articulo->descripcion); ?></td>
                    <td class="right"><?php echo e($linea->cantidad); ?></td>
                    <td class="right"><?php echo e($moneda); ?> <?php echo e(number_format($linea->precio_unitario, 2)); ?></td>
                    <td class="right"><?php echo e($moneda); ?> <?php echo e(number_format($linea->total, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <table class="totales">
        <tr><td>Subtotal</td><td class="right"><?php echo e($moneda); ?> <?php echo e(number_format($subtotal, 2)); ?></td></tr>
        <tr><td>IVA</td><td class="right"><?php echo e($moneda); ?> <?php echo e(number_format($factura->IVA, 2)); ?></td></tr>
        <tr><td><strong>Total a pagar</strong></td><td class="right"><strong><?php echo e($moneda); ?> <?php echo e(number_format($factura->total_factura, 2)); ?></strong></td></tr>
    </table>
</body>
</html><?php /**PATH C:\tareas\web_integrado\ProyectoFinal\tienda-quesos\resources\views/facturas/pdf.blade.php ENDPATH**/ ?>