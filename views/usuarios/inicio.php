<?php
$hayFiltros = ($filtros['busqueda'] !== '' || $filtros['estado'] !== '');
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Usuarios</h1>
        <p class="text-secondary mb-0">Personas registradas para el préstamo presencial de libros (máx. 3 préstamos activos).</p>
    </div>
    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
        <i class="bi bi-person-plus me-1"></i>Nuevo usuario
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="modulo" value="usuarios">

            <div class="col-12 col-md-6">
                <label class="form-label small text-secondary mb-1" for="busquedaUsuarios">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="busquedaUsuarios" type="search" name="busqueda"
                           value="<?php echo e($filtros['busqueda']); ?>"
                           placeholder="Nombre, teléfono o correo...">
                </div>
            </div>

            <div class="col-8 col-md-4">
                <label class="form-label small text-secondary mb-1" for="filtroEstadoUsuario">Estado</label>
                <select class="form-select" id="filtroEstadoUsuario" name="estado">
                    <option value="">Todos los usuarios</option>
                    <option value="vencidos" <?php echo $filtros['estado'] === 'vencidos' ? 'selected' : ''; ?>>Con préstamos vencidos</option>
                    <option value="activos" <?php echo $filtros['estado'] === 'activos' ? 'selected' : ''; ?>>Activos</option>
                    <option value="inactivos" <?php echo $filtros['estado'] === 'inactivos' ? 'selected' : ''; ?>>Inactivos</option>
                </select>
            </div>

            <div class="col-4 col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if ($hayFiltros): ?>
                    <a class="btn btn-outline-secondary" href="index.php?modulo=usuarios" title="Limpiar filtros">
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
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Préstamos activos</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                No se encontraron usuarios con los criterios indicados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <?php
                            $idUsuario = (int) $usuario['id_usuario'];
                            $activos = (int) $usuario['prestamos_activos'];
                            $vencidos = (int) $usuario['prestamos_vencidos'];
                            $historico = (int) $usuario['total_historico'];
                            ?>
                            <tr class="<?php echo $vencidos > 0 ? 'table-danger' : ''; ?>">
                                <td><?php echo $idUsuario; ?></td>
                                <td>
                                    <a href="index.php?modulo=usuarios&pagina=detalle&id=<?php echo $idUsuario; ?>"
                                       class="fw-semibold text-decoration-none">
                                        <?php echo e($usuario['nombre']); ?>
                                    </a>
                                    <?php if ($vencidos > 0): ?>
                                        <span class="badge text-bg-danger ms-1">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i><?php echo $vencidos; ?> vencido(s)
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($usuario['telefono']); ?></td>
                                <td><?php echo e($usuario['correo'] ?? '—'); ?></td>
                                <td>
                                    <span class="badge <?php echo $activos >= 3 ? 'text-bg-warning' : ($activos > 0 ? 'text-bg-primary' : 'text-bg-light border text-dark'); ?>">
                                        <?php echo $activos; ?> / 3
                                    </span>
                                </td>
                                <td>
                                    <?php if ((int) $usuario['activo'] === 1): ?>
                                        <span class="badge text-bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="index.php?modulo=usuarios&pagina=detalle&id=<?php echo $idUsuario; ?>"
                                       class="btn btn-sm btn-outline-primary" title="Ver ficha y préstamos">
                                        <i class="bi bi-card-list me-1"></i>Ficha
                                    </a>
                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                            title="Editar usuario"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarUsuario"
                                            data-id="<?php echo $idUsuario; ?>"
                                            data-nombre="<?php echo e($usuario['nombre']); ?>"
                                            data-telefono="<?php echo e($usuario['telefono']); ?>"
                                            data-correo="<?php echo e($usuario['correo'] ?? ''); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?php if ((int) $usuario['activo'] === 1): ?>
                                        <button class="btn btn-sm btn-outline-warning" type="button"
                                                title="<?php echo $activos > 0 ? 'Tiene préstamos pendientes' : 'Desactivar usuario'; ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Desactivar usuario"
                                                data-confirm-mensaje="¿Deseas desactivar a «<?php echo e($usuario['nombre']); ?>»? No podrá recibir nuevos préstamos mientras esté inactivo."
                                                data-confirm-modulo="usuarios"
                                                data-confirm-accion="desactivar"
                                                data-confirm-id="<?php echo $idUsuario; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-warning"
                                                data-confirm-btn-texto="Desactivar">
                                            Desactivar
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-success" type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Activar usuario"
                                                data-confirm-mensaje="¿Deseas reactivar a «<?php echo e($usuario['nombre']); ?>»?"
                                                data-confirm-modulo="usuarios"
                                                data-confirm-accion="activar"
                                                data-confirm-id="<?php echo $idUsuario; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-success"
                                                data-confirm-btn-texto="Activar">
                                            Activar
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($historico === 0): ?>
                                        <button class="btn btn-sm btn-outline-danger" type="button"
                                                title="Eliminar usuario sin historial"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Eliminar usuario"
                                                data-confirm-mensaje="¿Deseas eliminar permanentemente a «<?php echo e($usuario['nombre']); ?>»?"
                                                data-confirm-modulo="usuarios"
                                                data-confirm-accion="eliminar"
                                                data-confirm-id="<?php echo $idUsuario; ?>"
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
        <p class="text-secondary small mt-3 mb-0">
            Total de usuarios mostrados: <?php echo count($usuarios); ?>. Las filas en rojo indican devoluciones pendientes vencidas.
        </p>
    </div>
</div>

<!-- Modal: Nuevo Usuario -->
<div class="modal fade" id="modalNuevoUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-person-plus me-2"></i>Registrar nuevo usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="usuarios">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="nuevoUsuarioNombre">Nombre completo *</label>
                        <input class="form-control" id="nuevoUsuarioNombre" name="nombre" maxlength="120" required placeholder="Ej. María Solís Herrera">
                        <div class="invalid-feedback">Ingresa el nombre completo.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nuevoUsuarioTelefono">Teléfono *</label>
                        <input class="form-control" id="nuevoUsuarioTelefono" name="telefono" maxlength="20" required placeholder="Ej. 8888-0001">
                        <div class="invalid-feedback">Ingresa el número de teléfono.</div>
                    </div>
                    <div>
                        <label class="form-label" for="nuevoUsuarioCorreo">Correo electrónico (opcional)</label>
                        <input class="form-control" id="nuevoUsuarioCorreo" name="correo" type="email" maxlength="150" placeholder="correo@ejemplo.com">
                        <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
