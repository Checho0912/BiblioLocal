<?php
$idUsuario = (int) $usuarioDetalle['id_usuario'];
$activos = (int) $usuarioDetalle['prestamos_activos'];
$vencidos = (int) $usuarioDetalle['prestamos_vencidos'];
$puedePrestar = ((int) $usuarioDetalle['activo'] === 1 && $activos < 3 && !empty($ejemplaresDisponibles));
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="index.php?modulo=usuarios">Usuarios</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo e($usuarioDetalle['nombre']); ?></li>
    </ol>
</nav>

<div class="card border-0 shadow-sm mb-4 <?php echo $vencidos > 0 ? 'border-start border-danger border-4' : ''; ?>">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h1 class="h3 fw-bold mb-0"><?php echo e($usuarioDetalle['nombre']); ?></h1>
                    <?php if ((int) $usuarioDetalle['activo'] === 1): ?>
                        <span class="badge text-bg-success">Activo</span>
                    <?php else: ?>
                        <span class="badge text-bg-secondary">Inactivo</span>
                    <?php endif; ?>
                    <?php if ($vencidos > 0): ?>
                        <span class="badge text-bg-danger">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i><?php echo $vencidos; ?> préstamo(s) vencido(s)
                        </span>
                    <?php endif; ?>
                </div>
                <div class="text-secondary small d-flex flex-wrap gap-3">
                    <span><i class="bi bi-telephone me-1"></i><?php echo e($usuarioDetalle['telefono']); ?></span>
                    <span><i class="bi bi-envelope me-1"></i><?php echo e($usuarioDetalle['correo'] ?? 'Sin correo registrado'); ?></span>
                    <span><i class="bi bi-book me-1"></i>Préstamos activos: <strong><?php echo $activos; ?> / 3</strong></span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?php if ($puedePrestar): ?>
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalAsignarUsuario">
                        <i class="bi bi-plus-lg me-1"></i>Asignar préstamo
                    </button>
                <?php endif; ?>
                <button class="btn btn-outline-secondary btn-sm" type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditarUsuario"
                        data-id="<?php echo $idUsuario; ?>"
                        data-nombre="<?php echo e($usuarioDetalle['nombre']); ?>"
                        data-telefono="<?php echo e($usuarioDetalle['telefono']); ?>"
                        data-correo="<?php echo e($usuarioDetalle['correo'] ?? ''); ?>">
                    <i class="bi bi-pencil me-1"></i>Editar datos
                </button>
                <a href="index.php?modulo=usuarios" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Préstamos activos -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h5 fw-semibold mb-0">
            <i class="bi bi-hourglass-split me-1 text-primary"></i>Préstamos activos (<?php echo count($prestamosActivos); ?> / 3)
        </h2>
    </div>
    <div class="card-body">
        <?php if (empty($prestamosActivos)): ?>
            <p class="text-secondary mb-0">Este usuario no tiene libros pendientes de devolución.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Libro</th>
                            <th>Asignación</th>
                            <th>Fecha límite</th>
                            <th>Registrado por</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamosActivos as $p): ?>
                            <tr class="<?php echo $p['estado'] === 'Vencido' ? 'table-danger' : ''; ?>">
                                <td class="font-monospace fw-semibold"><?php echo e($p['codigo']); ?></td>
                                <td>
                                    <div class="fw-medium"><?php echo e($p['titulo']); ?></div>
                                    <div class="small text-secondary"><?php echo e($p['autor']); ?></div>
                                </td>
                                <td><?php echo e($p['fecha_asignacion']); ?></td>
                                <td><?php echo e($p['fecha_limite']); ?></td>
                                <td class="small"><?php echo e($p['registrado_por_nombre']); ?></td>
                                <td>
                                    <?php if ($p['estado'] === 'Vencido'): ?>
                                        <span class="badge text-bg-danger">Vencido (+<?php echo (int) $p['dias_atraso']; ?> d)</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-warning">Pendiente</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-success" type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalConfirmarAccion"
                                            data-confirm-titulo="Registrar devolución"
                                            data-confirm-mensaje="¿Confirmar la devolución de «<?php echo e($p['titulo']); ?>» (<?php echo e($p['codigo']); ?>)?"
                                            data-confirm-modulo="prestamos"
                                            data-confirm-accion="devolver"
                                            data-confirm-id="<?php echo (int) $p['id_prestamo']; ?>"
                                            data-confirm-origen="<?php echo e($urlActual); ?>"
                                            data-confirm-btn-clase="btn-success"
                                            data-confirm-btn-texto="Registrar devolución">
                                        <i class="bi bi-check2-circle me-1"></i>Devolver
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Historial devuelto -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h5 fw-semibold mb-0">
            <i class="bi bi-clock-history me-1 text-secondary"></i>Historial de devoluciones (<?php echo count($prestamosHistorial); ?>)
        </h2>
    </div>
    <div class="card-body">
        <?php if (empty($prestamosHistorial)): ?>
            <p class="text-secondary mb-0">Aún no hay préstamos devueltos en el historial de este usuario.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Libro</th>
                            <th>Asignación</th>
                            <th>Fecha límite</th>
                            <th>Devolución</th>
                            <th>Registrado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamosHistorial as $p): ?>
                            <tr>
                                <td class="font-monospace"><?php echo e($p['codigo']); ?></td>
                                <td><?php echo e($p['titulo']); ?></td>
                                <td><?php echo e($p['fecha_asignacion']); ?></td>
                                <td><?php echo e($p['fecha_limite']); ?></td>
                                <td>
                                    <span class="badge text-bg-success"><?php echo e($p['fecha_devolucion']); ?></span>
                                </td>
                                <td class="small text-secondary"><?php echo e($p['registrado_por_nombre']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: Asignar préstamo a este usuario -->
<?php if ($puedePrestar): ?>
<div class="modal fade" id="modalAsignarUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-plus-circle me-2"></i>Asignar préstamo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="prestamos">
                <input type="hidden" name="accion" value="asignar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <input type="hidden" name="id_usuario" value="<?php echo $idUsuario; ?>">
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        <div><strong>Usuario:</strong> <?php echo e($usuarioDetalle['nombre']); ?> (<?php echo $activos; ?>/3 activos)</div>
                        <div><strong>Plazo:</strong> 14 días (vence el <?php echo date('d/m/Y', strtotime('+14 days')); ?>)</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-secondary" for="filtrarEjemplarUsuario">Buscar ejemplar disponible</label>
                        <input type="search" class="form-control form-control-sm" id="filtrarEjemplarUsuario"
                               data-filter-select="#selectEjemplarUsuario" placeholder="Código LIB-XXXXXX o título...">
                    </div>
                    <div>
                        <label class="form-label" for="selectEjemplarUsuario">Ejemplar disponible *</label>
                        <select class="form-select" id="selectEjemplarUsuario" name="id_ejemplar" required>
                            <option value="">Selecciona un ejemplar...</option>
                            <?php foreach ($ejemplaresDisponibles as $ej): ?>
                                <option value="<?php echo (int) $ej['id_ejemplar']; ?>">
                                    <?php echo e($ej['codigo']); ?> · <?php echo e($ej['titulo']); ?> (<?php echo e($ej['autor']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona un ejemplar disponible.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Confirmar préstamo</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal: Editar Usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-pencil-square me-2"></i>Editar usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="usuarios">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <input type="hidden" name="id" id="editUsuarioId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="editUsuarioNombre">Nombre completo *</label>
                        <input class="form-control" id="editUsuarioNombre" name="nombre" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="editUsuarioTelefono">Teléfono *</label>
                        <input class="form-control" id="editUsuarioTelefono" name="telefono" maxlength="20" required>
                    </div>
                    <div>
                        <label class="form-label" for="editUsuarioCorreo">Correo electrónico (opcional)</label>
                        <input class="form-control" id="editUsuarioCorreo" name="correo" type="email" maxlength="150">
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
