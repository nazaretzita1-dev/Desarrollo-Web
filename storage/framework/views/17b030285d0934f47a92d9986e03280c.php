<?php $__env->startSection('titulo', 'Clientes'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Clientes</h1>
    <a href="<?php echo e(route('clientes.create')); ?>" class="btn btn-primary">+ Nuevo cliente</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Buscar por documento, nombres o apellidos">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100">Buscar</button>
    </div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>Documento</th><th>Tipo</th><th>Nombres</th><th>Apellidos</th><th>Ciudad</th><th>Teléfono</th><th></th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c->Documento); ?></td>
                <td><?php echo e($c->tipoDocumento->Descripcion); ?></td>
                <td><?php echo e($c->Nombres); ?></td>
                <td><?php echo e($c->Apellidos); ?></td>
                <td><?php echo e($c->ciudad->Nombre_ciudad); ?></td>
                <td><?php echo e($c->Telefono); ?></td>
                <td><a href="<?php echo e(route('clientes.edit', $c)); ?>" class="btn btn-sm btn-outline-primary">Editar</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">Sin resultados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($clientes->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\ProyectoFinal\tienda-quesos\resources\views/clientes/index.blade.php ENDPATH**/ ?>