<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Mi perfil</h1>
    <p class="text-secondary mb-0">Consulta tu información personal y administra tus credenciales de acceso.</p>
</div>

<?php if ($debeCambiarContrasena): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-shield-exclamation fs-5"></i>
        <div>
            <strong>Cambio de contraseña requerido:</strong> tu cuenta fue creada con una contraseña temporal. Actualízala abajo para habilitar el resto de módulos.
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 fw-semibold mb-3"><i class="bi bi-person-badge me-2 text-primary"></i>Información general</h2>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label text-secondary small">Nombre completo</label>
                        <input class="form-control bg-light" value="<?php echo e($perfil['nombre']); ?>" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-secondary small">Teléfono</label>
                        <input class="form-control bg-light" value="<?php echo e($perfil['telefono']); ?>" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-secondary small">Rol asignado</label>
                        <input class="form-control bg-light" value="<?php echo e(ucfirst($perfil['rol'])); ?>" readonly>
                    </div>
                </div>
                <p class="small text-secondary mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>El nombre y teléfono los modifica únicamente un administrador.
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-semibold mb-3"><i class="bi bi-envelope-at me-2 text-primary"></i>Actualizar correo electrónico</h2>
                <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                    <?php echo csrfInput(); ?>
                    <input type="hidden" name="modulo" value="perfil">
                    <input type="hidden" name="accion" value="cambiar_correo">
                    <input type="hidden" name="origen" value="index.php?modulo=perfil">

                    <div class="mb-3">
                        <label class="form-label" for="perfilCorreo">Correo electrónico *</label>
                        <input class="form-control" id="perfilCorreo" name="correo" type="email"
                               maxlength="150" value="<?php echo e($perfil['correo']); ?>" required>
                        <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                        <div class="form-text">Este correo se utiliza para iniciar sesión en BiblioLocal.</div>
                    </div>

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2 me-1"></i>Guardar correo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-semibold mb-3"><i class="bi bi-key me-2 text-primary"></i>Cambiar contraseña</h2>
                <form method="POST" action="acciones.php" class="needs-validation" data-password-match-form novalidate>
                    <?php echo csrfInput(); ?>
                    <input type="hidden" name="modulo" value="perfil">
                    <input type="hidden" name="accion" value="cambiar_contrasena">
                    <input type="hidden" name="origen" value="index.php?modulo=perfil">

                    <div class="mb-3">
                        <label class="form-label" for="contrasenaActual">Contraseña actual *</label>
                        <input class="form-control" id="contrasenaActual" name="contrasena_actual" type="password" required>
                        <div class="invalid-feedback">Ingresa tu contraseña actual.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="contrasenaNueva">Nueva contraseña *</label>
                        <input class="form-control" id="contrasenaNueva" name="contrasena_nueva" type="password" minlength="8" required data-password-source>
                        <div class="form-text">Mínimo 8 caracteres. Se almacena protegida mediante hash seguro.</div>
                        <div class="invalid-feedback">La nueva contraseña debe tener al menos 8 caracteres.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="contrasenaConfirmar">Confirmar nueva contraseña *</label>
                        <input class="form-control" id="contrasenaConfirmar" name="contrasena_confirmar" type="password" minlength="8" required data-password-confirm>
                        <div class="invalid-feedback">Las contraseñas no coinciden.</div>
                    </div>

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-shield-check me-1"></i>Actualizar contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
