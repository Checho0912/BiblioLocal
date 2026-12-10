<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?modulo=libros">BiblioLocal</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'libros' ? 'active' : ''; ?>"
                       href="index.php?modulo=libros">Libros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'usuarios' ? 'active' : ''; ?>"
                       href="index.php?modulo=usuarios">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'prestamos' ? 'active' : ''; ?>"
                       href="index.php?modulo=prestamos">Préstamos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'perfil' ? 'active' : ''; ?>"
                       href="index.php?modulo=perfil">Mi perfil</a>
                </li>
                <?php if ($rol === 'administrador'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $modulo === 'personal' ? 'active' : ''; ?>"
                           href="index.php?modulo=personal">Personal</a>
                    </li>
                <?php endif; ?>
            </ul>
            <span class="navbar-text text-white-50 small me-3">
                <?php echo htmlspecialchars($nombre); ?> · <?php echo ucfirst($rol); ?>
            </span>
            <a href="index.php?modulo=logout" class="btn btn-outline-light btn-sm">Salir</a>
        </div>
    </div>
</nav>