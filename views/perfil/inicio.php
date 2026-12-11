<div class="mb-4">
    <h1 class="h3 mb-1">Mi perfil</h1>
    <p class="text-secondary mb-0">Información de la cuenta del personal.</p>
</div>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show py-2 small">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($perfil['cambiar_contrasena'])): ?>
    <div class="alert alert-warning py-2 small">
        <strong>Atención:</strong> Tu cuenta tiene una contraseña temporal asignada por el administrador. Debes actualizarla antes de utilizar los demás módulos.
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h5 mb-3">Datos generales</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Nombre</label>
                <input class="form-control" value="<?php echo htmlspecialchars($perfil['nombre']); ?>" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input class="form-control" value="<?php echo htmlspecialchars($perfil['telefono']); ?>" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Rol</label>
                <input class="form-control" value="<?php echo ucfirst($perfil['rol']); ?>" disabled>
            </div>
        </div>
        <p class="small text-secondary mt-3 mb-0">El nombre y teléfono los modifica un administrador.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 mb-3">Cambiar correo electrónico</h2>
                <form method="POST" action="acciones.php">
                    <?php echo campoCsrf(); ?>
                    <input type="hidden" name="modulo" value="perfil">
                    <input type="hidden" name="accion" value="cambiar_correo">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input class="form-control" type="email" name="correo"
                               value="<?php echo htmlspecialchars($perfil['correo']); ?>" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Actualizar correo</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 mb-3">Cambiar contraseña</h2>
                <form method="POST" action="acciones.php">
                    <?php echo campoCsrf(); ?>
                    <input type="hidden" name="modulo" value="perfil">
                    <input type="hidden" name="accion" value="cambiar_contrasena">
                    <div class="mb-3">
                        <label class="form-label">Contraseña actual</label>
                        <input class="form-control" type="password" name="contrasena_actual" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input class="form-control" type="password" name="contrasena_nueva" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input class="form-control" type="password" name="contrasena_confirmar" minlength="6" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Actualizar contraseña</button>
                </form>
            </div>
        </div>
    </div>
</div>
