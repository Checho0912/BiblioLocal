<?php
$hayFiltros = ($filtros['busqueda'] !== '' || $filtros['estado'] !== '');
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Préstamos</h1>
        <p class="text-secondary mb-0">Control de asignaciones presenciales, plazos de 14 días, vencimientos y devoluciones.</p>
    </div>
    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalPrestamo">
        <i class="bi bi-plus-lg me-1"></i>Nuevo préstamo
    </button>
</div>

<!-- Tarjetas resumen -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-secondary mb-1">Préstamos activos</div>
                <div class="h3 fw-bold mb-0 text-primary"><?php echo (int) $resumenPrestamos['activos']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 <?php echo (int) $resumenPrestamos['vencidos'] > 0 ? 'border-start border-danger border-4' : ''; ?>">
            <div class="card-body">
                <div class="small text-secondary mb-1">Vencidos (+14 días)</div>
                <div class="h3 fw-bold mb-0 text-danger"><?php echo (int) $resumenPrestamos['vencidos']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-secondary mb-1">Devueltos</div>
                <div class="h3 fw-bold mb-0 text-success"><?php echo (int) $resumenPrestamos['devueltos']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-secondary mb-1">Ejemplares disponibles</div>
                <div class="h3 fw-bold mb-0 text-dark"><?php echo (int) $resumenPrestamos['ejemplares_disponibles']; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="modulo" value="prestamos">

            <div class="col-12 col-md-6">
                <label class="form-label small text-secondary mb-1" for="busquedaPrestamos">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="busquedaPrestamos" type="search" name="busqueda"
                           value="<?php echo e($filtros['busqueda']); ?>"
                           placeholder="Usuario, título, código LIB-XXXXXX o bibliotecario...">
                </div>
            </div>

            <div class="col-8 col-md-4">
                <label class="form-label small text-secondary mb-1" for="filtroEstadoPrestamo">Estado</label>
                <select class="form-select" id="filtroEstadoPrestamo" name="estado">
                    <option value="">Todos</option>
                    <option value="Activos" <?php echo $filtros['estado'] === 'Activos' ? 'selected' : ''; ?>>Todos los activos (Pendientes + Vencidos)</option>
                    <option value="Vencido" <?php echo $filtros['estado'] === 'Vencido' ? 'selected' : ''; ?>>Solo vencidos</option>
                    <option value="Pendiente" <?php echo $filtros['estado'] === 'Pendiente' ? 'selected' : ''; ?>>Pendientes al día</option>
                    <option value="Devuelto" <?php echo $filtros['estado'] === 'Devuelto' ? 'selected' : ''; ?>>Devueltos</option>
                </select>
            </div>

            <div class="col-4 col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if ($hayFiltros): ?>
                    <a class="btn btn-outline-secondary" href="index.php?modulo=prestamos" title="Limpiar filtros">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Libro / Código</th>
                        <th>Registrado por</th>
                        <th>Asignación</th>
                        <th>Fecha límite</th>
                        <th>Devolución</th>
                        <th>Estado</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($prestamos)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No se encontraron préstamos con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prestamos as $prestamo): ?>
                            <tr class="<?php echo $prestamo['estado'] === 'Vencido' ? 'table-danger' : ''; ?>">
                                <td><?php echo (int) $prestamo['id_prestamo']; ?></td>
                                <td>
                                    <a href="index.php?modulo=usuarios&pagina=detalle&id=<?php echo (int) $prestamo['id_usuario']; ?>"
                                       class="fw-semibold text-decoration-none">
                                        <?php echo e($prestamo['usuario']); ?>
                                    </a>
                                    <div class="small text-secondary"><?php echo e($prestamo['usuario_telefono']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-medium"><?php echo e($prestamo['titulo']); ?></div>
                                    <span class="font-monospace small text-secondary"><?php echo e($prestamo['codigo']); ?></span>
                                </td>
                                <td class="small"><?php echo e($prestamo['registrado_por_nombre']); ?></td>
                                <td><?php echo e($prestamo['fecha_asignacion']); ?></td>
                                <td><?php echo e($prestamo['fecha_limite']); ?></td>
                                <td><?php echo e($prestamo['fecha_devolucion'] ?? '—'); ?></td>
                                <td>
                                    <?php if ($prestamo['estado'] === 'Devuelto'): ?>
                                        <span class="badge text-bg-success">Devuelto</span>
                                    <?php elseif ($prestamo['estado'] === 'Vencido'): ?>
                                        <span class="badge text-bg-danger">
                                            Vencido (+<?php echo (int) $prestamo['dias_atraso']; ?> d)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge text-bg-warning">Pendiente</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?php if ($prestamo['fecha_devolucion'] === null): ?>
                                        <button class="btn btn-sm btn-success" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Registrar devolución"
                                                data-confirm-mensaje="¿Confirmar la devolución de «<?php echo e($prestamo['titulo']); ?>» (<?php echo e($prestamo['codigo']); ?>) asignado a <?php echo e($prestamo['usuario']); ?>?"
                                                data-confirm-modulo="prestamos"
                                                data-confirm-accion="devolver"
                                                data-confirm-id="<?php echo (int) $prestamo['id_prestamo']; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-success"
                                                data-confirm-btn-texto="Registrar devolución">
                                            <i class="bi bi-check2-circle me-1"></i>Devolver
                                        </button>
                                    <?php else: ?>
                                        <span class="text-secondary small">Completado</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mt-3 mb-0">Total de préstamos mostrados: <?php echo count($prestamos); ?></p>
    </div>
</div>

<!-- Modal: Nuevo Préstamo -->
<div class="modal fade" id="modalPrestamo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-arrow-left-right me-2"></i>Registrar nuevo préstamo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="prestamos">
                <input type="hidden" name="accion" value="asignar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <div class="modal-body">
                    <?php if (empty($usuariosDisponibles) || empty($ejemplaresDisponibles)): ?>
                        <div class="alert alert-warning mb-0">
                            Para registrar un préstamo debe existir al menos un usuario activo con menos de 3 préstamos pendientes y un ejemplar disponible.
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small text-secondary mb-1" for="filtrarUsuarioPrestamo">Buscar usuario</label>
                                <input type="search" class="form-control form-control-sm mb-2" id="filtrarUsuarioPrestamo"
                                       data-filter-select="#selectUsuarioPrestamo" placeholder="Filtrar por nombre o teléfono...">
                                <label class="form-label" for="selectUsuarioPrestamo">Usuario receptor (máx. 3 préstamos activos) *</label>
                                <select class="form-select" id="selectUsuarioPrestamo" name="id_usuario" required>
                                    <option value="">Selecciona un usuario...</option>
                                    <?php foreach ($usuariosDisponibles as $u): ?>
                                        <option value="<?php echo (int) $u['id_usuario']; ?>">
                                            <?php echo e($u['nombre']); ?> (<?php echo e($u['telefono']); ?>) — <?php echo (int) $u['prestamos_activos']; ?>/3 activos<?php echo (int) $u['prestamos_vencidos'] > 0 ? ' [CON ATRASO]' : ''; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Selecciona un usuario válido.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small text-secondary mb-1" for="filtrarEjemplarPrestamo">Buscar ejemplar disponible</label>
                                <input type="search" class="form-control form-control-sm mb-2" id="filtrarEjemplarPrestamo"
                                       data-filter-select="#selectEjemplarPrestamo" placeholder="Filtrar por código LIB-XXXXXX, título o autor...">
                                <label class="form-label" for="selectEjemplarPrestamo">Ejemplar disponible *</label>
                                <select class="form-select" id="selectEjemplarPrestamo" name="id_ejemplar" required>
                                    <option value="">Selecciona un ejemplar...</option>
                                    <?php foreach ($ejemplaresDisponibles as $ej): ?>
                                        <option value="<?php echo (int) $ej['id_ejemplar']; ?>">
                                            <?php echo e($ej['codigo']); ?> · <?php echo e($ej['titulo']); ?> (<?php echo e($ej['autor']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Selecciona un ejemplar disponible.</div>
                            </div>

                            <div class="col-12">
                                <div class="alert alert-light border small mb-0 d-flex flex-wrap justify-content-between gap-2">
                                    <span><strong>Fecha de asignación:</strong> <?php echo date('d/m/Y'); ?></span>
                                    <span><strong>Fecha límite (14 días):</strong> <?php echo date('d/m/Y', strtotime('+14 days')); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <?php if (!empty($usuariosDisponibles) && !empty($ejemplaresDisponibles)): ?>
                        <button type="submit" class="btn btn-primary">Asignar préstamo</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
