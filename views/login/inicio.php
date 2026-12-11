<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 text-center mb-4">BiblioLocal</h1>
                <p class="text-secondary text-center mb-4">Iniciar sesión</p>

                <?php if (!empty($error_login)): ?>
                    <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error_login); ?></div>
                <?php endif; ?>

                <form method="POST" action="index.php?modulo=login">
                    <?php echo campoCsrf(); ?>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input class="form-control" type="email" name="correo" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input class="form-control" type="password" name="contrasena" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Entrar</button>
                </form>
            </div>
        </div>
    </div>
</div>