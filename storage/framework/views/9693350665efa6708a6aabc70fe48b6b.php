<?php $__env->startSection('titulo', 'Proveedores'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Proveedores</h1>
    <a href="<?php echo e(route('proveedores.create')); ?>" class="btn btn-primary">+ Nuevo proveedor</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Buscar por RUC, nombre o nombre comercial">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100">Buscar</button>
    </div>
</form>

<table class="table table-striped bg-white align-middle">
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
                <td><a href="<?php echo e(route('proveedores.edit', $p)); ?>" class="btn btn-sm btn-outline-primary">Editar</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted">Sin resultados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($proveedores->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\ProyectoFinal\tienda-quesos\resources\views/proveedores/index.blade.php ENDPATH**/ ?>