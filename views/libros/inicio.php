<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Libros</h1>
        <p class="text-secondary mb-0">Listado general de los libros de la biblioteca.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="index.php?modulo=prestamos">Ver préstamos</a>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalLibro">Añadir libro</button>
    </div>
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
        <form method="GET" action="index.php" class="row g-2 mb-3">
            <input type="hidden" name="modulo" value="libros">
            <input type="hidden" name="pagina" value="inicio">
            <div class="col-md-4">
                <input class="form-control" type="search" name="busqueda"
                       value="<?php echo htmlspecialchars($busqueda ?? ''); ?>"
                       placeholder="Buscar título, autor o editorial...">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="genero">
                    <option value="">Todos los géneros</option>
                    <?php foreach ($generos as $g): ?>
                        <option value="<?php echo htmlspecialchars($g); ?>" <?php echo ($genero ?? '') === $g ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($g); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="idioma">
                    <option value="">Todos los idiomas</option>
                    <?php foreach ($idiomas as $idi): ?>
                        <option value="<?php echo htmlspecialchars($idi); ?>" <?php echo ($idioma ?? '') === $idi ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($idi); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="disponibilidad">
                    <option value="">Disponibilidad</option>
                    <option value="disponibles" <?php echo ($disponibilidad ?? '') === 'disponibles' ? 'selected' : ''; ?>>Disponibles</option>
                    <option value="no_disponibles" <?php echo ($disponibilidad ?? '') === 'no_disponibles' ? 'selected' : ''; ?>>Sin disponibles</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if (($busqueda ?? '') !== '' || ($genero ?? '') !== '' || ($idioma ?? '') !== '' || ($disponibilidad ?? '') !== ''): ?>
                    <a href="index.php?modulo=libros" class="btn btn-outline-secondary">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editorial</th>
                        <th>Género</th>
                        <th>Idioma</th>
                        <th>Disponibles</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($libros)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-3">No se encontraron libros con los filtros aplicados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($libros as $libro): ?>
                            <?php
                            $copias = $ejemplaresPorLibro[$libro['id_libro']] ?? [];
                            $disponibles = 0;
                            foreach ($copias as $c) {
                                if ($c['habilitado'] && !$c['prestado']) {
                                    $disponibles++;
                                }
                            }
                            $idCollapse = 'copiasLibro' . (int) $libro['id_libro'];
                            ?>
                            <tr>
                                <td><?php echo (int) $libro['id_libro']; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($libro['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                                <td><?php echo htmlspecialchars($libro['editorial']); ?></td>
                                <td><?php echo htmlspecialchars($libro['genero']); ?></td>
                                <td><?php echo htmlspecialchars($libro['idioma']); ?></td>
                                <td>
                                    <?php if ($disponibles > 0): ?>
                                        <span class="badge text-bg-success"><?php echo $disponibles; ?> / <?php echo count($copias); ?></span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">0 / <?php echo count($copias); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#<?php echo $idCollapse; ?>">
                                        Ejemplares
                                    </button>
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
                            <tr class="collapse" id="<?php echo $idCollapse; ?>">
                                <td colspan="8" class="bg-light">
                                    <div class="p-2">
                                        <p class="small mb-2">
                                            <strong>Año:</strong> <?php echo htmlspecialchars($libro['anio_publicacion'] ?? 'No indicado'); ?>
                                            · <strong>Descripción:</strong> <?php echo htmlspecialchars($libro['descripcion'] ?? 'Sin descripción.'); ?>
                                        </p>
                                        <?php if (empty($copias)): ?>
                                            <p class="small text-secondary mb-0">Este libro aún no tiene ejemplares registrados.</p>
                                        <?php else: ?>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php foreach ($copias as $copia): ?>
                                                    <?php if (!$copia['habilitado']): ?>
                                                        <div class="d-inline-flex align-items-center border rounded bg-white px-2 py-1 gap-2">
                                                            <span class="badge text-bg-secondary"><?php echo htmlspecialchars($copia['codigo']); ?> · Deshabilitado</span>
                                                            <form method="POST" action="acciones.php" class="d-inline">
                                                                <input type="hidden" name="modulo" value="ejemplares">
                                                                <input type="hidden" name="accion" value="habilitar">
                                                                <input type="hidden" name="id" value="<?php echo (int) $copia['id_ejemplar']; ?>">
                                                                <input type="hidden" name="volver_libros" value="1">
                                                                <button class="btn btn-sm btn-outline-success">Habilitar</button>
                                                            </form>
                                                        </div>
                                                    <?php elseif ($copia['prestado']): ?>
                                                        <div class="d-inline-flex align-items-center border rounded bg-warning-subtle px-2 py-1 gap-2">
                                                            <span class="badge text-bg-warning"><?php echo htmlspecialchars($copia['codigo']); ?> · Prestado</span>
                                                            <form method="POST" action="acciones.php" class="d-inline" onsubmit="return confirm('¿Registrar devolución?')">
                                                                <input type="hidden" name="modulo" value="prestamos">
                                                                <input type="hidden" name="accion" value="devolver">
                                                                <input type="hidden" name="id" value="<?php echo (int) $copia['id_prestamo']; ?>">
                                                                <input type="hidden" name="volver_libros" value="1">
                                                                <button class="btn btn-sm btn-outline-success">Devolver</button>
                                                            </form>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="d-inline-flex align-items-center border rounded bg-white px-2 py-1 gap-2">
                                                            <span class="badge text-bg-success"><?php echo htmlspecialchars($copia['codigo']); ?> · Disponible</span>
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-primary py-0 px-2 btn-prestar-rapido"
                                                                    data-id-ejemplar="<?php echo (int) $copia['id_ejemplar']; ?>"
                                                                    data-etiqueta="<?php echo htmlspecialchars($copia['codigo'] . ' — ' . $libro['titulo']); ?>">
                                                                Prestar
                                                            </button>
                                                            <form method="POST" action="acciones.php" class="d-inline" onsubmit="return confirm('¿Deshabilitar este ejemplar?')">
                                                                <input type="hidden" name="modulo" value="ejemplares">
                                                                <input type="hidden" name="accion" value="deshabilitar">
                                                                <input type="hidden" name="id" value="<?php echo (int) $copia['id_ejemplar']; ?>">
                                                                <input type="hidden" name="volver_libros" value="1">
                                                                <button class="btn btn-sm btn-outline-warning">Deshabilitar</button>
                                                            </form>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
                    <div class="mb-3" id="campoCantidadLibro">
                        <label class="form-label" for="cantidadLibro">Cantidad de ejemplares</label>
                        <input class="form-control" type="number" name="cantidad" id="cantidadLibro" min="1" max="100" value="1" required>
                    </div>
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

<div class="modal fade" id="modalPrestamoRapido" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="acciones.php">
                <div class="modal-header">
                    <h5 class="modal-title">Asignar ejemplar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="modulo" value="prestamos">
                    <input type="hidden" name="accion" value="asignar">
                    <input type="hidden" name="id_ejemplar" id="idEjemplarRapido">
                    <input type="hidden" name="volver_libros" value="1">
                    <div class="mb-3">
                        <label class="form-label">Ejemplar seleccionado</label>
                        <input class="form-control" id="etiquetaEjemplarRapido" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario activo</label>
                        <select class="form-select" name="id_usuario" required>
                            <option value="">Seleccionar usuario</option>
                            <?php
                            foreach ($usuariosActivos as $ua): ?>
                                <option value="<?php echo (int) $ua['id_usuario']; ?>"><?php echo htmlspecialchars($ua['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Confirmar préstamo (14 días)</button>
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
        document.getElementById('campoCantidadLibro').hidden = true;
        document.getElementById('cantidadLibro').disabled = true;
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
    document.getElementById('campoCantidadLibro').hidden = false;
    document.getElementById('cantidadLibro').disabled = false;
    document.getElementById('formLibro').reset();
});
document.querySelectorAll('.btn-prestar-rapido').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('idEjemplarRapido').value = btn.dataset.idEjemplar;
        document.getElementById('etiquetaEjemplarRapido').value = btn.dataset.etiqueta;
        new bootstrap.Modal(document.getElementById('modalPrestamoRapido')).show();
    });
});
</script>