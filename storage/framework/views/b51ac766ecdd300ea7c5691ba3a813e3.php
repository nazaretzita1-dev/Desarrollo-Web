<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('titulo', 'Inicio'); ?> · Tienda de Quesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('facturas.index')); ?>">🧀 Tienda de Quesos</a>
        <div class="navbar-nav flex-row gap-3">
            <a class="nav-link" href="<?php echo e(route('facturas.index')); ?>">Facturas</a>
            <a class="nav-link" href="<?php echo e(route('clientes.index')); ?>">Clientes</a>
            <a class="nav-link" href="<?php echo e(route('proveedores.index')); ?>">Proveedores</a>
            <a class="nav-link" href="<?php echo e(route('articulos.index')); ?>">Artículos</a>
            <a class="nav-link" href="<?php echo e(route('devoluciones.index')); ?>">Devoluciones</a>
            <a class="nav-link" href="<?php echo e(route('consultas.index')); ?>">Consultas</a>
        </div>
    </div>
</nav>

<main class="container pb-5">
    <?php if(session('ok')): ?>
        <div class="alert alert-success"><?php echo e(session('ok')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('contenido'); ?>
</main>
</body>
</html>
<?php /**PATH C:\tareas\web_integrado\ProyectoFinal\tienda-quesos\resources\views/layouts/app.blade.php ENDPATH**/ ?>