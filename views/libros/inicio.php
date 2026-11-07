<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Libros</h1>
        <p class="text-secondary mb-0">Listado general de los libros de la biblioteca.</p>
    </div>
    <button class="btn btn-primary" type="button" disabled>Añadir libro</button>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" href="index.php?modulo=libros&pagina=inicio">Inicio</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="index.php?modulo=libros&pagina=administracion">Administración</a>
    </li>
</ul>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input class="form-control" type="search" placeholder="Buscar título, autor o editorial (próximamente)" disabled>
            </div>
            <div class="col-md-3">
                <select class="form-select" disabled>
                    <option>Todos los géneros</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" disabled>
                    <option>Todas las disponibilidades</option>
                </select>
            </div>
        </div>

        <div class="alert alert-info py-2 small">
            Esta pantalla ya muestra los títulos reales de MySQL. Los filtros y acciones se agregarán después.
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editorial</th>
                        <th>Género</th>
                        <th>Idioma</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><?php echo (int) $libro['id_libro']; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($libro['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                            <td><?php echo htmlspecialchars($libro['editorial']); ?></td>
                            <td><?php echo htmlspecialchars($libro['genero']); ?></td>
                            <td><?php echo htmlspecialchars($libro['idioma']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de títulos: <?php echo count($libros); ?></p>
    </div>
</div>
