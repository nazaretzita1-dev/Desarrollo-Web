<?php $__env->startSection('titulo', 'Proveedores'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-pagina h3 mb-0"><i class="bi bi-truck me-1"></i> Proveedores</h1>
    <a href="<?php echo e(route('proveedores.create')); ?>" class="btn btn-queso"><i class="bi bi-plus-circle"></i> Nuevo proveedor</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Buscar por RUC, nombre o nombre comercial">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i> Buscar</button>
    </div>
</form>

<table class="table table-hover align-middle shadow-sm">
    <thead>
        <tr><th>N° documento</th><th>Nombre comercial</th><th>Nombre</th><th>Ciudad</th><th>Teléfono</th><th></th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($p->No_documento); ?></td>
                <td><?php echo e($p->Nombre_comercial); ?></td>
                <td><?php echo e($p->Nombre); ?> <?php echo e($p->Apellido); ?></td>
                <td><?php echo e($p->ciudad->Nombre_ciudad); ?></td>
                <td><?php echo e($p->Telefono); ?></td>
                <td class="text-nowrap"><a href="<?php echo e(route('proveedores.edit', $p)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-eliminar="<?php echo e(route('proveedores.destroy', $p)); ?>" data-nombre="<?php echo e($p->Nombre_comercial); ?>"><i class="bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted">Sin resultados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($proveedores->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/proveedores/index.blade.php ENDPATH**/ ?>