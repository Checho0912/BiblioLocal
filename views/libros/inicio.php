<?php
$hayFiltros = ($filtros['busqueda'] !== '' || $filtros['genero'] !== '' || $filtros['idioma'] !== '' || $filtros['disponibilidad'] !== '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Libros</h1>
        <p class="text-secondary mb-0">Catálogo interno de títulos y disponibilidad de ejemplares físicos.</p>
    </div>
    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalNuevoLibro">
        <i class="bi bi-plus-lg me-1"></i>Añadir libro
    </button>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" href="index.php?modulo=libros&pagina=inicio">
            <i class="bi bi-journal-bookmark me-1"></i>Inicio
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="index.php?modulo=libros&pagina=administracion">
            <i class="bi bi-upc-scan me-1"></i>Administración
        </a>
    </li>
</ul>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="modulo" value="libros">
            <input type="hidden" name="pagina" value="inicio">

            <div class="col-12 col-lg-4">
                <label class="form-label small text-secondary mb-1" for="filtroBusquedaLibros">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="filtroBusquedaLibros" type="search" name="busqueda"
                           value="<?php echo e($filtros['busqueda']); ?>"
                           placeholder="Título, autor o editorial...">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label small text-secondary mb-1" for="filtroGenero">Género</label>
                <select class="form-select" id="filtroGenero" name="genero">
                    <option value="">Todos</option>
                    <?php foreach ($generos as $g): ?>
                        <option value="<?php echo e($g); ?>" <?php echo $filtros['genero'] === $g ? 'selected' : ''; ?>>
                            <?php echo e($g); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label small text-secondary mb-1" for="filtroIdioma">Idioma</label>
                <select class="form-select" id="filtroIdioma" name="idioma">
                    <option value="">Todos</option>
                    <?php foreach ($idiomas as $idi): ?>
                        <option value="<?php echo e($idi); ?>" <?php echo $filtros['idioma'] === $idi ? 'selected' : ''; ?>>
                            <?php echo e($idi); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-8 col-md-4 col-lg-2">
                <label class="form-label small text-secondary mb-1" for="filtroDisp">Disponibilidad</label>
                <select class="form-select" id="filtroDisp" name="disponibilidad">
                    <option value="">Todas</option>
                    <option value="disponibles" <?php echo $filtros['disponibilidad'] === 'disponibles' ? 'selected' : ''; ?>>Disponibles</option>
                    <option value="no_disponibles" <?php echo $filtros['disponibilidad'] === 'no_disponibles' ? 'selected' : ''; ?>>Sin disponibles</option>
                </select>
            </div>

            <div class="col-4 col-lg-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if ($hayFiltros): ?>
                    <a class="btn btn-outline-secondary" href="index.php?modulo=libros" title="Limpiar filtros">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 44px;"></th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editorial</th>
                        <th>Género</th>
                        <th>Idioma</th>
                        <th>Disponibilidad</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($libros)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                <i class="bi bi-journal-x fs-3 d-block mb-2"></i>
                                No se encontraron títulos con los criterios seleccionados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($libros as $libro): ?>
                            <?php
                            $idLibro = (int) $libro['id_libro'];
                            $copias = $ejemplaresPorLibro[$idLibro] ?? [];
                            $disp = (int) $libro['ejemplares_disponibles'];
                            $total = (int) $libro['total_ejemplares'];
                            $vencidos = (int) $libro['ejemplares_vencidos'];
                            $collapseId = 'ejemplaresLibro' . $idLibro;
                            ?>
                            <tr>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary btn-desplegar"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#<?php echo $collapseId; ?>"
                                            aria-expanded="false"
                                            aria-controls="<?php echo $collapseId; ?>"
                                            title="Ver ejemplares de este libro">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($libro['titulo']); ?></div>
                                    <?php if (!empty($libro['anio_publicacion'])): ?>
                                        <span class="small text-secondary"><?php echo (int) $libro['anio_publicacion']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($libro['autor']); ?></td>
                                <td><?php echo e($libro['editorial']); ?></td>
                                <td><span class="badge text-bg-light border"><?php echo e($libro['genero']); ?></span></td>
                                <td><?php echo e($libro['idioma']); ?></td>
                                <td>
                                    <?php if ($total === 0): ?>
                                        <span class="badge text-bg-secondary">Sin copias</span>
                                    <?php elseif ($disp > 0): ?>
                                        <span class="badge text-bg-success"><?php echo $disp; ?> / <?php echo $total; ?> disp.</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-warning">0 / <?php echo $total; ?> disp.</span>
                                    <?php endif; ?>
                                    <?php if ($vencidos > 0): ?>
                                        <span class="badge text-bg-danger ms-1" title="Tiene ejemplares con préstamo vencido">
                                            <?php echo $vencidos; ?> venc.
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-info" type="button"
                                            title="Ver detalles"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetalleLibro"
                                            data-titulo="<?php echo e($libro['titulo']); ?>"
                                            data-autor="<?php echo e($libro['autor']); ?>"
                                            data-editorial="<?php echo e($libro['editorial']); ?>"
                                            data-genero="<?php echo e($libro['genero']); ?>"
                                            data-idioma="<?php echo e($libro['idioma']); ?>"
                                            data-anio="<?php echo e($libro['anio_publicacion'] ?? 'No especificado'); ?>"
                                            data-descripcion="<?php echo e($libro['descripcion'] ?? 'Sin descripción registrada.'); ?>"
                                            data-total="<?php echo $total; ?>"
                                            data-disponibles="<?php echo $disp; ?>"
                                            data-prestados="<?php echo (int) $libro['ejemplares_prestados']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" type="button"
                                            title="Editar título"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarLibro"
                                            data-id="<?php echo $idLibro; ?>"
                                            data-titulo="<?php echo e($libro['titulo']); ?>"
                                            data-autor="<?php echo e($libro['autor']); ?>"
                                            data-editorial="<?php echo e($libro['editorial']); ?>"
                                            data-genero="<?php echo e($libro['genero']); ?>"
                                            data-idioma="<?php echo e($libro['idioma']); ?>"
                                            data-anio="<?php echo e($libro['anio_publicacion'] ?? ''); ?>"
                                            data-descripcion="<?php echo e($libro['descripcion'] ?? ''); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" type="button"
                                            title="Agregar ejemplares"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAgregarCopiasLibro"
                                            data-id-libro="<?php echo $idLibro; ?>"
                                            data-titulo="<?php echo e($libro['titulo']); ?>">
                                        <i class="bi bi-plus-square"></i>
                                    </button>
                                    <?php if ($total === 0): ?>
                                        <button class="btn btn-sm btn-outline-danger" type="button"
                                                title="Eliminar título sin ejemplares"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Eliminar título"
                                                data-confirm-mensaje="¿Deseas eliminar «<?php echo e($libro['titulo']); ?>» del catálogo?"
                                                data-confirm-modulo="libros"
                                                data-confirm-accion="eliminar"
                                                data-confirm-id="<?php echo $idLibro; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-danger"
                                                data-confirm-btn-texto="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr class="collapse fila-ejemplares" id="<?php echo $collapseId; ?>">
                                <td colspan="8" class="bg-body-tertiary p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="small fw-semibold text-secondary">
                                            <i class="bi bi-collection me-1"></i>
                                            Ejemplares de «<?php echo e($libro['titulo']); ?>» (<?php echo count($copias); ?>)
                                        </span>
                                        <button class="btn btn-sm btn-outline-success py-0" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalAgregarCopiasLibro"
                                                data-id-libro="<?php echo $idLibro; ?>"
                                                data-titulo="<?php echo e($libro['titulo']); ?>">
                                            <i class="bi bi-plus-lg me-1"></i>Añadir copia
                                        </button>
                                    </div>

                                    <?php if (empty($copias)): ?>
                                        <p class="small text-secondary mb-0">Este título todavía no tiene ejemplares físicos registrados.</p>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered bg-white align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Código</th>
                                                        <th>Estado</th>
                                                        <th>Asignado a</th>
                                                        <th>Fecha límite</th>
                                                        <th class="text-end">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($copias as $copia): ?>
                                                        <?php
                                                        $claseFila = '';
                                                        if ($copia['estado'] === 'Vencido') {
                                                            $claseFila = 'table-danger';
                                                        } elseif ($copia['estado'] === 'Prestado') {
                                                            $claseFila = 'table-warning';
                                                        }
                                                        ?>
                                                        <tr class="<?php echo $claseFila; ?>">
                                                            <td class="font-monospace fw-semibold"><?php echo e($copia['codigo']); ?></td>
                                                            <td>
                                                                <?php if ($copia['estado'] === 'Disponible'): ?>
                                                                    <span class="badge text-bg-success">Disponible</span>
                                                                <?php elseif ($copia['estado'] === 'Prestado'): ?>
                                                                    <span class="badge text-bg-warning">Prestado</span>
                                                                <?php elseif ($copia['estado'] === 'Vencido'): ?>
                                                                    <span class="badge text-bg-danger">Vencido</span>
                                                                <?php else: ?>
                                                                    <span class="badge text-bg-secondary">Deshabilitado</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($copia['usuario_prestamo'])): ?>
                                                                    <a href="index.php?modulo=usuarios&pagina=detalle&id=<?php echo (int) $copia['id_usuario_prestamo']; ?>"
                                                                       class="text-decoration-none fw-medium">
                                                                        <?php echo e($copia['usuario_prestamo']); ?>
                                                                    </a>
                                                                <?php else: ?>
                                                                    <span class="text-secondary">—</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo e($copia['fecha_limite'] ?? '—'); ?></td>
                                                            <td class="text-end text-nowrap">
                                                                <?php if ($copia['estado'] === 'Disponible'): ?>
                                                                    <button class="btn btn-sm btn-primary py-0" type="button"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalPrestarEjemplar"
                                                                            data-id-ejemplar="<?php echo (int) $copia['id_ejemplar']; ?>"
                                                                            data-codigo="<?php echo e($copia['codigo']); ?>"
                                                                            data-titulo="<?php echo e($libro['titulo']); ?>">
                                                                        <i class="bi bi-arrow-right-circle me-1"></i>Prestar
                                                                    </button>
                                                                    <button class="btn btn-sm btn-outline-secondary py-0" type="button"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalConfirmarAccion"
                                                                            data-confirm-titulo="Deshabilitar ejemplar"
                                                                            data-confirm-mensaje="¿Deseas deshabilitar el ejemplar <?php echo e($copia['codigo']); ?>?"
                                                                            data-confirm-modulo="ejemplares"
                                                                            data-confirm-accion="deshabilitar"
                                                                            data-confirm-id="<?php echo (int) $copia['id_ejemplar']; ?>"
                                                                            data-confirm-origen="<?php echo e($urlActual); ?>"
                                                                            data-confirm-btn-clase="btn-secondary"
                                                                            data-confirm-btn-texto="Deshabilitar">
                                                                        Deshabilitar
                                                                    </button>
                                                                <?php elseif ($copia['estado'] === 'Prestado' || $copia['estado'] === 'Vencido'): ?>
                                                                    <button class="btn btn-sm btn-success py-0" type="button"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalConfirmarAccion"
                                                                            data-confirm-titulo="Registrar devolución"
                                                                            data-confirm-mensaje="¿Confirmar la devolución del ejemplar <?php echo e($copia['codigo']); ?> prestado a <?php echo e($copia['usuario_prestamo']); ?>?"
                                                                            data-confirm-modulo="prestamos"
                                                                            data-confirm-accion="devolver"
                                                                            data-confirm-id="<?php echo (int) $copia['id_prestamo_activo']; ?>"
                                                                            data-confirm-origen="<?php echo e($urlActual); ?>"
                                                                            data-confirm-btn-clase="btn-success"
                                                                            data-confirm-btn-texto="Registrar devolución">
                                                                        <i class="bi bi-check2-circle me-1"></i>Devolver
                                                                    </button>
                                                                <?php else: ?>
                                                                    <button class="btn btn-sm btn-outline-success py-0" type="button"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalConfirmarAccion"
                                                                            data-confirm-titulo="Habilitar ejemplar"
                                                                            data-confirm-mensaje="¿Deseas habilitar nuevamente el ejemplar <?php echo e($copia['codigo']); ?>?"
                                                                            data-confirm-modulo="ejemplares"
                                                                            data-confirm-accion="habilitar"
                                                                            data-confirm-id="<?php echo (int) $copia['id_ejemplar']; ?>"
                                                                            data-confirm-origen="<?php echo e($urlActual); ?>"
                                                                            data-confirm-btn-clase="btn-success"
                                                                            data-confirm-btn-texto="Habilitar">
                                                                        Habilitar
                                                                    </button>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="text-secondary small mt-3 mb-0">
            Mostrando <?php echo count($libros); ?> título(s). Haz clic en la flecha de cada fila para desplegar sus ejemplares.
        </p>
    </div>
</div>

<!-- Modal: Nuevo Libro -->
<div class="modal fade" id="modalNuevoLibro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-journal-plus me-2"></i>Añadir libro al catálogo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="libros">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="nuevoTitulo">Título *</label>
                            <input class="form-control" id="nuevoTitulo" name="titulo" maxlength="200" required>
                            <div class="invalid-feedback">Ingresa el título del libro.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="nuevoAnio">Año de publicación</label>
                            <input class="form-control" id="nuevoAnio" name="anio_publicacion" type="number" min="1000" max="<?php echo (int) date('Y') + 1; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="nuevoAutor">Autor *</label>
                            <input class="form-control" id="nuevoAutor" name="autor" maxlength="150" required>
                            <div class="invalid-feedback">Ingresa el autor.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="nuevaEditorial">Editorial *</label>
                            <input class="form-control" id="nuevaEditorial" name="editorial" maxlength="150" required>
                            <div class="invalid-feedback">Ingresa la editorial.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="nuevoGenero">Género *</label>
                            <input class="form-control" id="nuevoGenero" name="genero" list="listaGeneros" maxlength="100" required>
                            <datalist id="listaGeneros">
                                <?php foreach ($generos as $g): ?>
                                    <option value="<?php echo e($g); ?>">
                                <?php endforeach; ?>
                            </datalist>
                            <div class="invalid-feedback">Ingresa el género.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="nuevoIdioma">Idioma *</label>
                            <input class="form-control" id="nuevoIdioma" name="idioma" list="listaIdiomas" maxlength="50" required>
                            <datalist id="listaIdiomas">
                                <?php foreach ($idiomas as $idi): ?>
                                    <option value="<?php echo e($idi); ?>">
                                <?php endforeach; ?>
                            </datalist>
                            <div class="invalid-feedback">Ingresa el idioma.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="cantidadInicial">Ejemplares iniciales</label>
                            <input class="form-control" id="cantidadInicial" name="cantidad_ejemplares" type="number" min="0" max="100" value="1" required>
                            <div class="form-text">Genera códigos LIB-XXXXXX automáticamente.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="nuevaDescripcion">Descripción</label>
                            <textarea class="form-control" id="nuevaDescripcion" name="descripcion" rows="3" placeholder="Resumen breve del libro (opcional)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar libro</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Editar Libro -->
<div class="modal fade" id="modalEditarLibro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-pencil-square me-2"></i>Editar libro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="libros">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <input type="hidden" name="id" id="editLibroId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="editLibroTitulo">Título *</label>
                            <input class="form-control" id="editLibroTitulo" name="titulo" maxlength="200" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="editLibroAnio">Año de publicación</label>
                            <input class="form-control" id="editLibroAnio" name="anio_publicacion" type="number" min="1000" max="<?php echo (int) date('Y') + 1; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editLibroAutor">Autor *</label>
                            <input class="form-control" id="editLibroAutor" name="autor" maxlength="150" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editLibroEditorial">Editorial *</label>
                            <input class="form-control" id="editLibroEditorial" name="editorial" maxlength="150" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editLibroGenero">Género *</label>
                            <input class="form-control" id="editLibroGenero" name="genero" list="listaGeneros" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editLibroIdioma">Idioma *</label>
                            <input class="form-control" id="editLibroIdioma" name="idioma" list="listaIdiomas" maxlength="50" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="editLibroDescripcion">Descripción</label>
                            <textarea class="form-control" id="editLibroDescripcion" name="descripcion" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Detalle del Libro -->
<div class="modal fade" id="modalDetalleLibro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="detalleLibroTitulo">Detalle del libro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-secondary">Autor</dt>
                    <dd class="col-sm-8" id="detalleLibroAutor"></dd>
                    <dt class="col-sm-4 text-secondary">Editorial</dt>
                    <dd class="col-sm-8" id="detalleLibroEditorial"></dd>
                    <dt class="col-sm-4 text-secondary">Género</dt>
                    <dd class="col-sm-8" id="detalleLibroGenero"></dd>
                    <dt class="col-sm-4 text-secondary">Idioma</dt>
                    <dd class="col-sm-8" id="detalleLibroIdioma"></dd>
                    <dt class="col-sm-4 text-secondary">Año</dt>
                    <dd class="col-sm-8" id="detalleLibroAnio"></dd>
                    <dt class="col-sm-4 text-secondary">Ejemplares</dt>
                    <dd class="col-sm-8" id="detalleLibroResumen"></dd>
                    <dt class="col-sm-4 text-secondary">Descripción</dt>
                    <dd class="col-sm-8 mb-0" id="detalleLibroDescripcion"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Añadir copias a título existente -->
<div class="modal fade" id="modalAgregarCopiasLibro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-plus-square me-2"></i>Añadir ejemplares</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="ejemplares">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <input type="hidden" name="id_libro" id="agregarCopiasLibroId">
                <div class="modal-body">
                    <p class="mb-3">Libro: <strong id="agregarCopiasLibroTitulo"></strong></p>
                    <label class="form-label" for="agregarCopiasCantidad">Cantidad de ejemplares nuevos *</label>
                    <input class="form-control" id="agregarCopiasCantidad" name="cantidad" type="number" min="1" max="100" value="1" required>
                    <div class="form-text">Cada ejemplar recibirá un código único automático (LIB-XXXXXX).</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Agregar ejemplares</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Prestar Ejemplar Rápido -->
<div class="modal fade" id="modalPrestarEjemplar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-arrow-right-circle me-2"></i>Asignar préstamo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="prestamos">
                <input type="hidden" name="accion" value="asignar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <input type="hidden" name="id_ejemplar" id="prestarIdEjemplar">
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        <div><strong>Ejemplar:</strong> <span class="font-monospace" id="prestarCodigo"></span></div>
                        <div><strong>Libro:</strong> <span id="prestarTitulo"></span></div>
                        <div><strong>Plazo:</strong> 14 días (vence el <?php echo date('d/m/Y', strtotime('+14 days')); ?>)</div>
                    </div>

                    <?php if (empty($usuariosDisponibles)): ?>
                        <div class="alert alert-warning mb-0">
                            No hay usuarios activos disponibles con menos de 3 préstamos pendientes.
                        </div>
                    <?php else: ?>
                        <div class="mb-2">
                            <label class="form-label small text-secondary" for="buscarUsuarioRapido">Filtrar usuario</label>
                            <input type="search" class="form-control form-control-sm" id="buscarUsuarioRapido"
                                   data-filter-select="#prestarSelectUsuario" placeholder="Escribe nombre o teléfono...">
                        </div>
                        <div>
                            <label class="form-label" for="prestarSelectUsuario">Usuario receptor *</label>
                            <select class="form-select" id="prestarSelectUsuario" name="id_usuario" required>
                                <option value="">Selecciona un usuario...</option>
                                <?php foreach ($usuariosDisponibles as $u): ?>
                                    <option value="<?php echo (int) $u['id_usuario']; ?>">
                                        <?php echo e($u['nombre']); ?> (<?php echo e($u['telefono']); ?>) — <?php echo (int) $u['prestamos_activos']; ?>/3 préstamos<?php echo (int) $u['prestamos_vencidos'] > 0 ? ' [CON ATRASO]' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Selecciona el usuario que recibirá el libro.</div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <?php if (!empty($usuariosDisponibles)): ?>
                        <button type="submit" class="btn btn-primary">Confirmar préstamo</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
