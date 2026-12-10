<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <div class="text-center mb-4">
            <div class="login-logo mx-auto mb-3">
                <i class="bi bi-book-half"></i>
            </div>
            <h1 class="h3 fw-bold mb-1">BiblioLocal</h1>
            <p class="text-secondary small mb-0">Sistema interno de gestión bibliotecaria</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold mb-3">Iniciar sesión</h2>

                <?php if (!empty($flashes)): ?>
                    <?php foreach ($flashes as $flash): ?>
                        <div class="alert alert-<?php echo e($flash['tipo']); ?> py-2 small" role="alert">
                            <?php echo e($flash['mensaje']); ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($error_login)): ?>
                    <div class="alert alert-danger py-2 small d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?php echo e($error_login); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?modulo=login" class="needs-validation" novalidate>
                    <?php echo csrfInput(); ?>

                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input class="form-control" id="correo" type="email" name="correo"
                                   value="<?php echo e($correo_ingresado ?? ''); ?>"
                                   placeholder="usuario@bibliolocal.test" required autofocus>
                            <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input class="form-control" id="contrasena" type="password" name="contrasena"
                                   placeholder="Ingresa tu contraseña" required>
                            <button class="btn btn-outline-secondary" type="button" data-toggle-password="#contrasena"
                                    aria-label="Mostrar u ocultar contraseña">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">Ingresa tu contraseña.</div>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Entrar
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-secondary small mt-3 mb-0">
            Acceso exclusivo para personal autorizado de la biblioteca.
        </p>
    </div>
</div>
