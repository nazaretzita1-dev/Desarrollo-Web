<?php $__env->startSection('titulo', 'Consultas'); ?>

<?php $__env->startSection('contenido'); ?>
<h1 class="titulo-pagina h3 mb-3"><i class="bi bi-bar-chart-line me-1"></i> Consultas</h1>

<form method="GET" class="card card-body mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Reporte</label>
            <select name="reporte" class="form-select">
                <option value="ventas_periodo" <?php if($reporte === 'ventas_periodo'): echo 'selected'; endif; ?>>Ventas por período</option>
                <option value="ventas_cliente" <?php if($reporte === 'ventas_cliente'): echo 'selected'; endif; ?>>Ventas por cliente</option>
                <option value="mas_vendidos" <?php if($reporte === 'mas_vendidos'): echo 'selected'; endif; ?>>Artículos más vendidos</option>
                <option value="stock_bajo" <?php if($reporte === 'stock_bajo'): echo 'selected'; endif; ?>>Stock bajo</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Desde</label>
            <input type="date" name="desde" value="<?php echo e($desde); ?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Hasta</label>
            <input type="date" name="hasta" value="<?php echo e($hasta); ?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Umbral stock</label>
            <input type="number" min="0" name="umbral" value="<?php echo e($umbral); ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <button class="btn btn-queso w-100"><i class="bi bi-search"></i> Consultar</button>
        </div>
    </div>
</form>

<h2 class="h5"><?php echo e($titulo); ?></h2>

<table class="table table-hover align-middle shadow-sm">
    <thead>
        <tr><?php $__currentLoopData = $columnas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($col); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $filas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><?php $__currentLoopData = $columnas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($fila[$col]); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="<?php echo e(count($columnas)); ?>" class="text-center text-muted">Sin datos para este criterio.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/consultas/index.blade.php ENDPATH**/ ?>