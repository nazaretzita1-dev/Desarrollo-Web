<?php $__env->startSection('titulo', $plural); ?>

<?php $__env->startSection('contenido'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-pagina h3 mb-0"><i class="bi <?php echo e($icono); ?> me-1"></i> <?php echo e($plural); ?></h1>
    <a href="<?php echo e(route($ruta . '.create')); ?>" class="btn btn-queso"><i class="bi bi-plus-circle"></i> Nuevo</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Buscar…">
        </div>
    </div>
    <div class="col-md-4"><button class="btn btn-outline-secondary w-100"><i class="bi bi-funnel"></i> Buscar</button></div>
</form>

<table class="table table-hover align-middle shadow-sm">
    <thead>
        <tr><th style="width:90px">Código</th><th><?php echo e($etiqueta); ?></th><th class="text-center">Registros que lo usan</th><th class="text-end" style="width:200px">Acciones</th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $usos = collect($relaciones)->sum(fn ($rel) => $r->{$rel . '_count'}); ?>
            <tr>
                <td><?php echo e($r->{$pk}); ?></td>
                <td><?php echo e($r->{$campo}); ?></td>
                <td class="text-center"><span class="badge <?php echo e($usos ? 'bg-secondary' : 'bg-light text-muted'); ?>"><?php echo e($usos); ?></span></td>
                <td class="text-end text-nowrap">
                    <a href="<?php echo e(route($ruta . '.edit', $r)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-eliminar="<?php echo e(route($ruta . '.destroy', $r)); ?>" data-nombre="<?php echo e($r->{$campo}); ?>"><i class="bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block"></i> Sin resultados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($registros->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/catalogos/index.blade.php ENDPATH**/ ?>