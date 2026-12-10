<?php $__env->startSection('titulo', 'Clientes'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-pagina h3 mb-0"><i class="bi bi-people me-1"></i> Clientes</h1>
    <a href="<?php echo e(route('clientes.create')); ?>" class="btn btn-queso"><i class="bi bi-plus-circle"></i> Nuevo cliente</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Buscar por documento, nombres o apellidos">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i> Buscar</button>
    </div>
</form>

<table class="table table-hover align-middle shadow-sm">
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
                <td class="text-nowrap"><a href="<?php echo e(route('clientes.edit', $c)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-eliminar="<?php echo e(route('clientes.destroy', $c)); ?>" data-nombre="<?php echo e($c->Nombres); ?> <?php echo e($c->Apellidos); ?>"><i class="bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">Sin resultados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($clientes->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/clientes/index.blade.php ENDPATH**/ ?>