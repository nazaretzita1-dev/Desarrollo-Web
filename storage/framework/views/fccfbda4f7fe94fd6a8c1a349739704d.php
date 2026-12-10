<?php $__env->startSection('titulo', 'Artículos'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-pagina h3 mb-0"><i class="bi bi-box-seam me-1"></i> Artículos</h1>
    <a href="<?php echo e(route('articulos.create')); ?>" class="btn btn-queso"><i class="bi bi-plus-circle"></i> Nuevo artículo</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Buscar por descripción">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i> Buscar</button>
    </div>
</form>

<table class="table table-hover align-middle shadow-sm">
    <thead>
        <tr><th>Descripción</th><th>Tipo</th><th>Proveedor</th><th class="text-end">P. venta</th><th class="text-end">P. costo</th><th class="text-end">Stock</th><th></th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $articulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($a->descripcion); ?></td>
                <td><?php echo e($a->tipo->descripcion_articulo); ?></td>
                <td><?php echo e($a->proveedor->Nombre_comercial); ?></td>
                <td class="text-end"><?php echo e(config('facturacion.moneda')); ?> <?php echo e(number_format($a->precio_venta, 2)); ?></td>
                <td class="text-end"><?php echo e(config('facturacion.moneda')); ?> <?php echo e(number_format($a->precio_costo, 2)); ?></td>
                <td class="text-end">
                    <span class="badge <?php echo e($a->stock <= config('facturacion.umbral_stock_bajo') ? 'bg-danger' : 'bg-success'); ?>"><?php echo e($a->stock); ?></span>
                </td>
                <td class="text-nowrap">
                    <a href="<?php echo e(route('articulos.edit', $a)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Editar</a>
                    <a href="<?php echo e(route('articulos.stock', $a)); ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-boxes"></i> Stock</a>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-eliminar="<?php echo e(route('articulos.destroy', $a)); ?>" data-nombre="<?php echo e($a->descripcion); ?>"><i class="bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">Sin resultados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($articulos->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/articulos/index.blade.php ENDPATH**/ ?>