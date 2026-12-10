<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Libros</h1>
        <p class="text-secondary mb-0">Listado general de los libros de la biblioteca.</p>
    </div>
    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalLibro">Añadir libro</button>
</div>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show py-2 small">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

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
                        <th>Acciones</th>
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
                            <td>
                                <button class="btn btn-sm btn-outline-primary btn-editar-libro"
                                    data-id="<?php echo $libro['id_libro']; ?>"
                                    data-titulo="<?php echo htmlspecialchars($libro['titulo']); ?>"
                                    data-autor="<?php echo htmlspecialchars($libro['autor']); ?>"
                                    data-editorial="<?php echo htmlspecialchars($libro['editorial']); ?>"
                                    data-genero="<?php echo htmlspecialchars($libro['genero']); ?>"
                                    data-idioma="<?php echo htmlspecialchars($libro['idioma']); ?>"
                                    data-anio="<?php echo htmlspecialchars($libro['anio_publicacion'] ?? ''); ?>"
                                    data-descripcion="<?php echo htmlspecialchars($libro['descripcion'] ?? ''); ?>">Editar</button>
                                <form method="POST" action="acciones.php" class="d-inline" onsubmit="return confirm('¿Eliminar este libro?')">
                                    <input type="hidden" name="modulo" value="libros">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?php echo $libro['id_libro']; ?>">
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de títulos: <?php echo count($libros); ?></p>
    </div>
</div>

<div class="modal fade" id="modalLibro" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="acciones.php" id="formLibro">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalLibro">Añadir libro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="modulo" value="libros">
                    <input type="hidden" name="accion" value="guardar" id="accionLibro">
                    <input type="hidden" name="id" id="idLibro">
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input class="form-control" name="titulo" id="tituloLibro" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Autor</label>
                        <input class="form-control" name="autor" id="autorLibro" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Editorial</label>
                        <input class="form-control" name="editorial" id="editorialLibro" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Género</label>
                            <input class="form-control" name="genero" id="generoLibro" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Idioma</label>
                            <input class="form-control" name="idioma" id="idiomaLibro" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Año de publicación</label>
                        <input class="form-control" name="anio_publicacion" id="anioLibro" type="number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" id="descripcionLibro" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-editar-libro').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('tituloModalLibro').textContent = 'Editar libro';
        document.getElementById('accionLibro').value = 'editar';
        document.getElementById('idLibro').value = btn.dataset.id;
        document.getElementById('tituloLibro').value = btn.dataset.titulo;
        document.getElementById('autorLibro').value = btn.dataset.autor;
        document.getElementById('editorialLibro').value = btn.dataset.editorial;
        document.getElementById('generoLibro').value = btn.dataset.genero;
        document.getElementById('idiomaLibro').value = btn.dataset.idioma;
        document.getElementById('anioLibro').value = btn.dataset.anio;
        document.getElementById('descripcionLibro').value = btn.dataset.descripcion;
        new bootstrap.Modal(document.getElementById('modalLibro')).show();
    });
});
document.getElementById('modalLibro').addEventListener('hidden.bs.modal', () => {
    document.getElementById('tituloModalLibro').textContent = 'Añadir libro';
    document.getElementById('accionLibro').value = 'guardar';
    document.getElementById('formLibro').reset();
});
</script>