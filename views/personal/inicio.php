<?php
$hayFiltros = ($filtros['busqueda'] !== '' || $filtros['estado'] !== '');
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Personal</h1>
        <p class="text-secondary mb-0">Administración de cuentas del personal bibliotecario (solo administradores).</p>
    </div>
    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalNuevoPersonal">
        <i class="bi bi-person-plus me-1"></i>Agregar bibliotecario
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="modulo" value="personal">

            <div class="col-12 col-md-6">
                <label class="form-label small text-secondary mb-1" for="busquedaPersonal">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" id="busquedaPersonal" type="search" name="busqueda"
                           value="<?php echo e($filtros['busqueda']); ?>"
                           placeholder="Nombre, correo o teléfono...">
                </div>
            </div>

            <div class="col-8 col-md-4">
                <label class="form-label small text-secondary mb-1" for="filtroEstadoPersonal">Estado</label>
                <select class="form-select" id="filtroEstadoPersonal" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="activo" <?php echo $filtros['estado'] === 'activo' ? 'selected' : ''; ?>>Activo</option>
                    <option value="suspendido" <?php echo $filtros['estado'] === 'suspendido' ? 'selected' : ''; ?>>Suspendido</option>
                    <option value="eliminado" <?php echo $filtros['estado'] === 'eliminado' ? 'selected' : ''; ?>>Eliminado</option>
                </select>
            </div>

            <div class="col-4 col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if ($hayFiltros): ?>
                    <a class="btn btn-outline-secondary" href="index.php?modulo=personal" title="Limpiar filtros">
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
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($personal)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                No se encontraron cuentas de personal.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($personal as $persona): ?>
                            <?php $idPersona = (int) $persona['id_personal']; ?>
                            <tr class="<?php echo $persona['estado'] === 'eliminado' ? 'table-secondary text-muted' : ''; ?>">
                                <td><?php echo $idPersona; ?></td>
                                <td class="fw-semibold">
                                    <?php echo e($persona['nombre']); ?>
                                    <?php if ($idPersona === $idPersonalActual): ?>
                                        <span class="badge text-bg-info ms-1">Tú</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($persona['telefono']); ?></td>
                                <td><?php echo e($persona['correo']); ?></td>
                                <td>
                                    <span class="badge <?php echo $persona['rol'] === 'administrador' ? 'text-bg-primary' : 'text-bg-light border text-dark'; ?>">
                                        <?php echo e(ucfirst($persona['rol'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($persona['estado'] === 'activo'): ?>
                                        <span class="badge text-bg-success">Activo</span>
                                    <?php elseif ($persona['estado'] === 'suspendido'): ?>
                                        <span class="badge text-bg-warning">Suspendido</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-danger">Eliminado</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?php if ($persona['rol'] === 'bibliotecario' && $persona['estado'] !== 'eliminado'): ?>
                                        <button class="btn btn-sm btn-outline-primary" type="button"
                                                title="Editar nombre y teléfono"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarPersonal"
                                                data-id="<?php echo $idPersona; ?>"
                                                data-nombre="<?php echo e($persona['nombre']); ?>"
                                                data-telefono="<?php echo e($persona['telefono']); ?>"
                                                data-correo="<?php echo e($persona['correo']); ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <?php if ($persona['estado'] === 'activo'): ?>
                                            <button class="btn btn-sm btn-outline-warning" type="button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalConfirmarAccion"
                                                    data-confirm-titulo="Suspender bibliotecario"
                                                    data-confirm-mensaje="¿Deseas suspender la cuenta de «<?php echo e($persona['nombre']); ?>»? No podrá iniciar sesión hasta ser reactivada."
                                                    data-confirm-modulo="personal"
                                                    data-confirm-accion="suspender"
                                                    data-confirm-id="<?php echo $idPersona; ?>"
                                                    data-confirm-origen="<?php echo e($urlActual); ?>"
                                                    data-confirm-btn-clase="btn-warning"
                                                    data-confirm-btn-texto="Suspender">
                                                Suspender
                                            </button>
                                        <?php elseif ($persona['estado'] === 'suspendido'): ?>
                                            <button class="btn btn-sm btn-outline-success" type="button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalConfirmarAccion"
                                                    data-confirm-titulo="Reactivar bibliotecario"
                                                    data-confirm-mensaje="¿Deseas reactivar la cuenta de «<?php echo e($persona['nombre']); ?>»?"
                                                    data-confirm-modulo="personal"
                                                    data-confirm-accion="activar"
                                                    data-confirm-id="<?php echo $idPersona; ?>"
                                                    data-confirm-origen="<?php echo e($urlActual); ?>"
                                                    data-confirm-btn-clase="btn-success"
                                                    data-confirm-btn-texto="Reactivar">
                                                Reactivar
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline-danger" type="button"
                                                title="Marcar cuenta como eliminada"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalConfirmarAccion"
                                                data-confirm-titulo="Marcar cuenta como eliminada"
                                                data-confirm-mensaje="¿Deseas marcar como eliminada la cuenta de «<?php echo e($persona['nombre']); ?>»? Esta acción bloquea el acceso permanentemente y conserva su historial de préstamos."
                                                data-confirm-modulo="personal"
                                                data-confirm-accion="eliminar"
                                                data-confirm-id="<?php echo $idPersona; ?>"
                                                data-confirm-origen="<?php echo e($urlActual); ?>"
                                                data-confirm-btn-clase="btn-danger"
                                                data-confirm-btn-texto="Marcar eliminada">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php elseif ($persona['rol'] === 'administrador'): ?>
                                        <button class="btn btn-sm btn-outline-secondary" type="button"
                                                title="Editar nombre y teléfono"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarPersonal"
                                                data-id="<?php echo $idPersona; ?>"
                                                data-nombre="<?php echo e($persona['nombre']); ?>"
                                                data-telefono="<?php echo e($persona['telefono']); ?>"
                                                data-correo="<?php echo e($persona['correo']); ?>">
                                            <i class="bi bi-pencil me-1"></i>Editar datos
                                        </button>
                                    <?php else: ?>
                                        <span class="small text-secondary">Baja permanente</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mt-3 mb-0">
            Total de cuentas: <?php echo count($personal); ?>. El correo y la contraseña solo pueden ser modificados por cada titular desde «Mi perfil».
        </p>
    </div>
</div>

<!-- Modal: Agregar Bibliotecario -->
<div class="modal fade" id="modalNuevoPersonal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-person-plus me-2"></i>Agregar bibliotecario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" data-password-match-form novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="personal">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="nuevoPersNombre">Nombre completo *</label>
                        <input class="form-control" id="nuevoPersNombre" name="nombre" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nuevoPersTel">Teléfono *</label>
                        <input class="form-control" id="nuevoPersTel" name="telefono" maxlength="20" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nuevoPersCorreo">Correo electrónico *</label>
                        <input class="form-control" id="nuevoPersCorreo" name="correo" type="email" maxlength="150" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nuevoPersPass">Contraseña inicial *</label>
                        <input class="form-control" id="nuevoPersPass" name="contrasena" type="password" minlength="8" required data-password-source>
                        <div class="form-text">Mínimo 8 caracteres. El bibliotecario deberá cambiarla en su primer acceso.</div>
                    </div>
                    <div>
                        <label class="form-label" for="nuevoPersPassConfirm">Confirmar contraseña inicial *</label>
                        <input class="form-control" id="nuevoPersPassConfirm" name="contrasena_confirmar" type="password" minlength="8" required data-password-confirm>
                        <div class="invalid-feedback">Las contraseñas no coinciden.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear cuenta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Editar Nombre y Teléfono de Personal -->
<div class="modal fade" id="modalEditarPersonal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold"><i class="bi bi-pencil-square me-2"></i>Editar datos del personal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST" action="acciones.php" class="needs-validation" novalidate>
                <?php echo csrfInput(); ?>
                <input type="hidden" name="modulo" value="personal">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="origen" value="<?php echo e($urlActual); ?>">
                <input type="hidden" name="id" id="editPersonalId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="editPersonalNombre">Nombre completo *</label>
                        <input class="form-control" id="editPersonalNombre" name="nombre" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="editPersonalTelefono">Teléfono *</label>
                        <input class="form-control" id="editPersonalTelefono" name="telefono" maxlength="20" required>
                    </div>
                    <div>
                        <label class="form-label text-secondary small" for="editPersonalCorreo">Correo (solo editable por el titular)</label>
                        <input class="form-control bg-light" id="editPersonalCorreo" disabled>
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
