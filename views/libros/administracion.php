<?php
$hayFiltros = ($filtros['busqueda'] !== '' || $filtros['estado'] !== '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Libros</h1>
        <p class="text-secondary mb-0">Control individual de copias físicas, estados reales y altas de ejemplares.</p>
    </div>
    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalEjemplar">
        <i class="bi bi-plus-lg me-1"></i>Añadir ejemplares
    </button>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="index.php?modulo=libros&pagina=inicio">
            <i class="bi bi-journal-bookmark me-1"></i>Inicio
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="index.php?modulo=libros&pagina=administracion">
            <i class="bi bi-upc-scan me-1"></i>Administración
        </a>
    </li>
</ul>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="modulo" value="libros">
            <input type="hidden" name="pagina" value="administracion">

            <div class="col-12 col-md-6">
                <label class="form-label small text-secondary mb-1" for="busquedaEjemplar">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="busquedaEjemplar" type="search" name="busqueda"
                           value="<?php echo e($filtros['busqueda']); ?>"
                           placeholder="Código LIB-XXXXXX, título, autor o usuario...">
                </div>
            </div>

            <div class="col-8 col-md-4">
                <label class="form-label small text-secondary mb-1" for="filtroEstadoEjemplar">Estado</label>
                <select class="form-select" id="filtroEstadoEjemplar" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="Disponible" <?php echo $filtros['estado'] === 'Disponible' ? 'selected' : ''; ?>>Disponible</option>
                    <option value="Prestado" <?php echo $filtros['estado'] === 'Prestado' ? 'selected' : ''; ?>>Prestado</option>
                    <option value="Vencido" <?php echo $filtros['estado'] === 'Vencido' ? 'selected' : ''; ?>>Vencido</option>
                    <option value="Deshabilitado" <?php echo $filtros['estado'] === 'Deshabilitado' ? 'selected' : ''; ?>>Deshabilitado</option>
                </select>
            </div>

            <div class="col-4 col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if ($hayFiltros): ?>
                    <a class="btn btn-outline-secondary" href="index.php?modulo=libros&pagina=administracion" title="Limpiar filtros">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Libro</th>
                        <th>Estado</th>
                        <th>Prestado a</th>
                        <th>Fecha límite</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ejemplares)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No se encontraron ejemplares con los filtros actuales.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ejemplares as $ejemplar): ?>
                            <?php
                            $claseFila = '';
                            if ($ejemplar['estado'] === 'Vencido') {
                                $claseFila = 'table-danger';
                            } elseif ($ejemplar['estado'] === 'Prestado') {
                                $claseFila = 'table-warning';
                            }
                            ?>
                            <tr class="<?php echo $claseFila; ?>">
                                <td class="font-monospace fw-semibold"><?php echo e($ejemplar['codigo']); ?></td>
                                <td>
                                    <div class="fw-medium"><?php echo e($ejemplar['titulo']); ?></div>
                                    <div class="small text-secondary"><?php echo e($ejemplar['autor']); ?></div>
                                </td>
                                <td>
                                    <?php if ($ejemplar['estado'] === 'Disponible'): ?>
                                        <span class="badge text-bg-success">Disponible</span>
                                    <?php elseif ($ejemplar['estado'] === 'Prestado'): ?>
                                        <span class="badge text-bg-warning">Prestado</span>
                                    <?php elseif ($ejemplar['estado'] === 'Vencido'): ?>
                                        <span class="badge text-bg-danger">Vencido</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Deshabilitado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($ejemplar['usuario_prestamo'])): ?>
                                        <a href="index.php?modulo=usuarios&pagina=detalle&id=<?php echo (int) $ejemplar['id_usuario_prestamo']; ?>"
                                           class="text-decoration-none fw-medium">
                                            <?php echo e($ejemplar['usuario_prestamo']); ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-secondary">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($ejemplar['fecha_limite'] ?? '—'); ?></td>
                                <td class="text-end text-nowrap">
                                    <?php if ($ejemplar['estado'] === 'Disponible'): ?>
                                        <button class="btn btn-sm btn-outline-primary" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPrestarEjemplar"
                                                data-id-ejemplar="<?php echo (int) $ejemplar['id_ejemplar']; ?>"
                                                data-codigo="<?php echo e($ejemplar['codigo']); ?>"
                                                data-titulo="<?php echo e($ejemplar['titulo']); ?>">
                                            Prestar
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Deshabilitar ejemplar"
                                                data-confirm-mensaje="¿Deseas deshabilitar el ejemplar <?php echo e($ejemplar['codigo']); ?>?"
                                                data-confirm-modulo="ejemplares"
                                                data-confirm-accion="deshabilitar"
                                                data-confirm-id="<?php echo (int) $ejemplar['id_ejemplar']; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-warning"
                                                data-confirm-btn-texto="Deshabilitar">
                                            Deshabilitar
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" type="button"
                                                title="Eliminar si nunca tuvo préstamos"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Eliminar ejemplar"
                                                data-confirm-mensaje="¿Deseas eliminar el ejemplar <?php echo e($ejemplar['codigo']); ?>? Solo es posible si no tiene historial."
                                                data-confirm-modulo="ejemplares"
                                                data-confirm-accion="eliminar"
                                                data-confirm-id="<?php echo (int) $ejemplar['id_ejemplar']; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-danger"
                                                data-confirm-btn-texto="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php elseif ($ejemplar['estado'] === 'Prestado' || $ejemplar['estado'] === 'Vencido'): ?>
                                        <button class="btn btn-sm btn-success" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Registrar devolución"
                                                data-confirm-mensaje="¿Confirmar la devolución del ejemplar <?php echo e($ejemplar['codigo']); ?>?"
                                                data-confirm-modulo="prestamos"
                                                data-confirm-accion="devolver"
                                                data-confirm-id="<?php echo (int) $ejemplar['id_prestamo_activo']; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-success"
                                                data-confirm-btn-texto="Registrar devolución">
                                            <i class="bi bi-check2-circle me-1"></i>Devolver
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-success" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Habilitar ejemplar"
                                                data-confirm-mensaje="¿Deseas habilitar el ejemplar <?php echo e($ejemplar['codigo']); ?>?"
                                                data-confirm-modulo="ejemplares"
                                                data-confirm-accion="habilitar"
                                                data-confirm-id="<?php echo (int) $ejemplar['id_ejemplar']; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-success"
                                                data-confirm-btn-texto="Habilitar">
                                            Habilitar
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" type="button"
                                                title="Eliminar si nunca tuvo préstamos"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Eliminar ejemplar"
                                                data-confirm-mensaje="¿Deseas eliminar el ejemplar <?php echo e($ejemplar['codigo']); ?>? Solo es posible si no tiene historial."
                                                data-confirm-modulo="ejemplares"
                                                data-confirm-accion="eliminar"
                                                data-confirm-id="<?php echo (int) $ejemplar['id_ejemplar']; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-danger"
                                                data-confirm-btn-texto="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="small text-secondary mt-3 mb-0">Total de ejemplares mostrados: <?php echo count($ejemplares); ?></p>
    </div>
</div>

<!-- Modal: Añadir ejemplares -->
<div class="modal fade" id="modalEjemplar" tabindex="-1" aria-hidden="true">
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
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="selectLibroEjemplar">Libro *</label>
                        <select class="form-select" id="selectLibroEjemplar" name="id_libro" required>
                            <option value="">Selecciona un título...</option>
                            <?php foreach ($librosCatalogo as $l): ?>
                                <option value="<?php echo (int) $l['id_libro']; ?>">
                                    <?php echo e($l['titulo']); ?> — <?php echo e($l['autor']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona el libro al que pertenecen las copias.</div>
                    </div>
                    <div>
                        <label class="form-label" for="cantidadEjemplarAdmin">Cantidad de ejemplares *</label>
                        <input class="form-control" id="cantidadEjemplarAdmin" name="cantidad" type="number" min="1" max="100" value="1" required>
                        <div class="form-text">Se generará automáticamente un código único LIB-XXXXXX por cada ejemplar.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agregar</button>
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
                            <label class="form-label small text-secondary" for="buscarUsuarioAdmin">Filtrar usuario</label>
                            <input type="search" class="form-control form-control-sm" id="buscarUsuarioAdmin"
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
                            <div class="invalid-feedback">Selecciona el usuario que recibirá el ejemplar.</div>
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
