<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · Tienda de Quesos</title>
    <link rel="icon" href="<?php echo e(asset('favicon.svg')); ?>" type="image/svg+xml">
    <link href="<?php echo e(asset('vendor/bootstrap/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <style>
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #3b2a14 0%, #6b4a1f 50%, #f5c542 100%);
            background-size: 300% 300%; animation: fondo 12s ease infinite;
            font-family: "Segoe UI", system-ui, sans-serif; overflow: hidden;
        }
        @keyframes fondo { 0%,100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }

        /* "Agujeros de queso" flotando en el fondo */
        .burbuja { position: fixed; border-radius: 50%; background: rgba(255, 217, 102, .18); animation: flotar linear infinite; z-index: 0; }
        @keyframes flotar { from { transform: translateY(110vh); } to { transform: translateY(-20vh); } }

        .tarjeta {
            position: relative; z-index: 1; width: 100%; max-width: 900px; margin: 1rem;
            border-radius: 1.25rem; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,.35);
            animation: entrar .7s cubic-bezier(.2,.8,.2,1);
        }
        @keyframes entrar { from { opacity: 0; transform: translateY(40px) scale(.96); } to { opacity: 1; transform: none; } }
        .tarjeta.sacudir { animation: sacudir .5s; }
        @keyframes sacudir { 20%,60% { transform: translateX(-10px); } 40%,80% { transform: translateX(10px); } }

        .panel-marca { background: #3b2a14; color: #fff; padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; }
        .panel-marca img { width: 140px; animation: girar 8s linear infinite; filter: drop-shadow(0 8px 16px rgba(0,0,0,.4)); }
        @keyframes girar { 0%,100% { transform: rotate(-6deg); } 50% { transform: rotate(6deg); } }
        .panel-marca h1 { font-weight: 800; margin-top: 1.25rem; }
        .panel-marca p { color: #f5c542; }
        .panel-marca li { list-style: none; color: rgba(255,255,255,.8); margin: .3rem 0; }
        .panel-marca li i { color: #f5c542; margin-right: .4rem; }

        .panel-form { background: #fff; padding: 3rem 2.5rem; }
        .input-group-text { background: #fff8e7; border-color: #e7d7ad; color: #c98f1c; }
        .form-control { border-color: #e7d7ad; }
        .form-control:focus { border-color: #f5c542; box-shadow: 0 0 0 .2rem rgba(245,197,66,.35); }
        .btn-entrar { background: #f5c542; color: #3b2a14; font-weight: 700; border: 0; padding: .7rem; transition: all .25s; }
        .btn-entrar:hover { background: #3b2a14; color: #f5c542; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(59,42,20,.3); }
        .alert { animation: entrar .4s ease; }
        .ver-clave { cursor: pointer; }
    </style>
</head>
<body>
    
    <?php $__currentLoopData = [[8, 60, 14], [22, 30, 18], [40, 90, 11], [63, 45, 16], [80, 70, 20], [92, 25, 13]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$izq, $tam, $dur]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span class="burbuja" style="left: <?php echo e($izq); ?>%; width: <?php echo e($tam); ?>px; height: <?php echo e($tam); ?>px; animation-duration: <?php echo e($dur); ?>s; animation-delay: -<?php echo e($dur / 2); ?>s"></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="tarjeta row g-0 <?php echo e($errors->any() ? 'sacudir' : ''); ?>">
        <div class="col-md-5 panel-marca">
            <img src="<?php echo e(asset('img/logo.svg')); ?>" alt="Logo Tienda de Quesos">
            <h1 class="h3">Tienda de Quesos</h1>
            <p class="mb-3">Sistema de facturación e inventario</p>
            <ul class="p-0 text-start small">
                <li><i class="bi bi-receipt"></i> Ventas con IGV y PDF</li>
                <li><i class="bi bi-box-seam"></i> Control de stock</li>
                <li><i class="bi bi-people"></i> Clientes y proveedores</li>
            </ul>
        </div>

        <div class="col-md-7 panel-form">
            <h2 class="h4 fw-bold mb-1" style="color:#3b2a14"><i class="bi bi-door-open me-1" style="color:#c98f1c"></i> Iniciar sesión</h2>
            <p class="text-muted mb-4">Ingrese sus credenciales para acceder al sistema.</p>

            <?php if(session('ok')): ?>
                <div class="alert alert-success d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> <?php echo e(session('ok')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.post')); ?>" id="formLogin" novalidate>
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="email">Correo electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="usuario@quesos.com" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" id="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="••••••••" required>
                        <span class="input-group-text ver-clave" id="verClave" title="Mostrar / ocultar contraseña"><i class="bi bi-eye-fill"></i></span>
                    </div>
                    <div class="form-text text-warning d-none" id="avisoMayus"><i class="bi bi-capslock-fill"></i> Bloq Mayús está activado</div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="recordar" id="recordar">
                    <label class="form-check-label" for="recordar">Recordarme</label>
                </div>

                <button class="btn btn-entrar w-100" id="btnEntrar">
                    <span class="texto"><i class="bi bi-box-arrow-in-right me-1"></i> Ingresar</span>
                    <span class="cargando d-none"><span class="spinner-border spinner-border-sm me-1"></span> Verificando…</span>
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0"><i class="bi bi-shield-lock"></i> IESTP Pedro P. Díaz · <?php echo e(date('Y')); ?></p>
        </div>
    </div>

    <script>
        const clave = document.getElementById('password');

        // Mostrar / ocultar contraseña
        document.getElementById('verClave').addEventListener('click', function () {
            const oculto = clave.type === 'password';
            clave.type = oculto ? 'text' : 'password';
            this.innerHTML = oculto ? '<i class="bi bi-eye-slash-fill"></i>' : '<i class="bi bi-eye-fill"></i>';
        });

        // Aviso de Bloq Mayús
        clave.addEventListener('keyup', e => {
            document.getElementById('avisoMayus').classList.toggle('d-none', !e.getModifierState('CapsLock'));
        });

        // Validación rápida y animación de carga al enviar
        document.getElementById('formLogin').addEventListener('submit', function (e) {
            const correo = document.getElementById('email');
            let valido = true;
            [correo, clave].forEach(campo => {
                const ok = campo.value.trim() !== '' && (campo.type !== 'email' || campo.checkValidity());
                campo.classList.toggle('is-invalid', !ok);
                valido = valido && ok;
            });
            if (!valido) {
                e.preventDefault();
                const t = document.querySelector('.tarjeta');
                t.classList.remove('sacudir'); void t.offsetWidth; t.classList.add('sacudir');
                return;
            }
            const btn = document.getElementById('btnEntrar');
            btn.disabled = true;
            btn.querySelector('.texto').classList.add('d-none');
            btn.querySelector('.cargando').classList.remove('d-none');
        });
    </script>
</body>
</html>
<?php /**PATH C:\tareas\web_integrado\tienda-quesos-completo\tienda-quesos\resources\views/auth/login.blade.php ENDPATH**/ ?>