<nav class="navbar navbar-expand-lg navbar-dark bg-bibliolocal shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php?modulo=libros">
            <i class="bi bi-book-half"></i>
            <span>BiblioLocal</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'libros' ? 'active fw-semibold' : ''; ?>"
                       href="index.php?modulo=libros">
                        <i class="bi bi-bookshelf me-1"></i>Libros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'usuarios' ? 'active fw-semibold' : ''; ?>"
                       href="index.php?modulo=usuarios">
                        <i class="bi bi-people me-1"></i>Usuarios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'prestamos' ? 'active fw-semibold' : ''; ?>"
                       href="index.php?modulo=prestamos">
                        <i class="bi bi-arrow-left-right me-1"></i>Préstamos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $modulo === 'perfil' ? 'active fw-semibold' : ''; ?>"
                       href="index.php?modulo=perfil">
                        <i class="bi bi-person-circle me-1"></i>Mi perfil
                    </a>
                </li>
                <?php if ($rol === 'administrador'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $modulo === 'personal' ? 'active fw-semibold' : ''; ?>"
                           href="index.php?modulo=personal">
                            <i class="bi bi-shield-lock me-1"></i>Personal
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="text-white small text-lg-end">
                    <div class="fw-semibold lh-sm"><?php echo e($nombre); ?></div>
                    <span class="badge text-bg-light text-primary-emphasis fw-medium">
                        <?php echo e(ucfirst($rol)); ?>
                    </span>
                </div>
                <form method="POST" action="index.php?modulo=logout" class="m-0">
                    <?php echo csrfInput(); ?>
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
