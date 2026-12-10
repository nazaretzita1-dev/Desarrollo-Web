<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('titulo', 'Inicio'); ?> · Tienda de Quesos</title>
    <link rel="icon" href="<?php echo e(asset('favicon.svg')); ?>" type="image/svg+xml">
    <link href="<?php echo e(asset('vendor/bootstrap/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/estilos.css')); ?>" rel="stylesheet">
</head>
<body>
<?php
    // Marca como activo el enlace del menú de la sección actual
    $activo = fn (string $patron) => request()->routeIs($patron) ? 'active' : '';
?>


<aside class="sidebar" id="sidebar">
    <a href="<?php echo e(route('dashboard')); ?>" class="marca">
        <img src="<?php echo e(asset('img/logo.svg')); ?>" alt="Logo">
        <span><strong>Tienda de Quesos</strong><small>Sistema de facturación</small></span>
    </a>

    <nav class="nav flex-column">
        <a class="nav-link <?php echo e($activo('dashboard')); ?>" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>

        <div class="seccion">Ventas</div>
        <a class="nav-link <?php echo e($activo('facturas.create')); ?>" href="<?php echo e(route('facturas.create')); ?>"><i class="bi bi-cart-plus"></i> Nueva venta</a>
        <a class="nav-link <?php echo e(request()->routeIs('facturas.*') && !request()->routeIs('facturas.create') ? 'active' : ''); ?>" href="<?php echo e(route('facturas.index')); ?>"><i class="bi bi-receipt"></i> Facturas</a>
        <a class="nav-link <?php echo e($activo('devoluciones.*')); ?>" href="<?php echo e(route('devoluciones.index')); ?>"><i class="bi bi-arrow-counterclockwise"></i> Devoluciones</a>

        <div class="seccion">Maestros</div>
        <a class="nav-link <?php echo e($activo('clientes.*')); ?>" href="<?php echo e(route('clientes.index')); ?>"><i class="bi bi-people"></i> Clientes</a>
        <a class="nav-link <?php echo e($activo('proveedores.*')); ?>" href="<?php echo e(route('proveedores.index')); ?>"><i class="bi bi-truck"></i> Proveedores</a>
        <a class="nav-link <?php echo e($activo('articulos.*')); ?>" href="<?php echo e(route('articulos.index')); ?>"><i class="bi bi-box-seam"></i> Artículos</a>

        <div class="seccion">Catálogos</div>
        <a class="nav-link <?php echo e($activo('tipos-articulo.*')); ?>" href="<?php echo e(route('tipos-articulo.index')); ?>"><i class="bi bi-tags"></i> Tipos de artículo</a>
        <a class="nav-link <?php echo e($activo('tipos-documento.*')); ?>" href="<?php echo e(route('tipos-documento.index')); ?>"><i class="bi bi-person-vcard"></i> Tipos de documento</a>
        <a class="nav-link <?php echo e($activo('ciudades.*')); ?>" href="<?php echo e(route('ciudades.index')); ?>"><i class="bi bi-geo-alt"></i> Ciudades</a>
        <a class="nav-link <?php echo e($activo('formas-pago.*')); ?>" href="<?php echo e(route('formas-pago.index')); ?>"><i class="bi bi-credit-card"></i> Formas de pago</a>

        <div class="seccion">Reportes</div>
        <a class="nav-link <?php echo e($activo('consultas.*')); ?>" href="<?php echo e(route('consultas.index')); ?>"><i class="bi bi-bar-chart-line"></i> Consultas</a>
    </nav>
</aside>

<div class="contenido">
    
    <header class="topbar d-flex justify-content-between align-items-center">
        <button class="btn btn-outline-secondary d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('abierta')">
            <i class="bi bi-list"></i>
        </button>
        <span class="text-muted d-none d-lg-inline"><i class="bi bi-calendar3 me-1"></i><?php echo e(now()->locale('es')->translatedFormat('l, d \d\e F \d\e Y')); ?></span>
        <div class="usuario">
            <span class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
            <span class="d-none d-sm-inline fw-semibold"><?php echo e(auth()->user()->name); ?></span>
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="ms-2">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-danger" title="Cerrar sesión"><i class="bi bi-box-arrow-right"></i> Salir</button>
            </form>
        </div>
    </header>

    <main class="container-fluid p-4">
        <?php if(session('ok')): ?>
            <div class="alert alert-success alert-dismissible alert-animada d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i> <span><?php echo e(session('ok')); ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible alert-animada d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i> <span><?php echo e(session('error')); ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible alert-animada">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Revise los datos:</div>
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="aparecer">
            <?php echo $__env->yieldContent('contenido'); ?>
        </div>
    </main>
</div>


<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><i class="bi bi-trash3 me-1"></i> Confirmar eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">¿Seguro que desea eliminar <strong id="nombreEliminar"></strong>? Esta acción no se puede deshacer.</div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <form method="POST" id="formEliminar">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger"><i class="bi bi-trash3"></i> Sí, eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('vendor/bootstrap/bootstrap.bundle.min.js')); ?>"></script>
<script>
    // Botones con data-eliminar="url" abren la ventana de confirmación
    document.querySelectorAll('[data-eliminar]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('formEliminar').action = btn.dataset.eliminar;
            document.getElementById('nombreEliminar').textContent = btn.dataset.nombre;
            bootstrap.Modal.getOrCreateInstance('#modalEliminar').show();
        });
    });
    // Las alertas de éxito se ocultan solas a los 5 segundos
    setTimeout(() => document.querySelectorAll('.alert-success').forEach(a => bootstrap.Alert.getOrCreateInstance(a).close()), 5000);
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/layouts/app.blade.php ENDPATH**/ ?>