<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Usuarios</h1>
        <p class="text-secondary mb-0">Personas registradas para el préstamo de libros.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuario">Nuevo usuario</button>
</div>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show py-2 small">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 mb-3">
            <input type="hidden" name="modulo" value="usuarios">
            <div class="col-md-6">
                <input class="form-control" type="search" name="busqueda"
                       value="<?php echo htmlspecialchars($busqueda ?? ''); ?>"
                       placeholder="Buscar por nombre, teléfono o correo...">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="estado">
                    <option value="">Todos los usuarios</option>
                    <option value="vencidos" <?php echo ($estado ?? '') === 'vencidos' ? 'selected' : ''; ?>>Con préstamos vencidos</option>
                    <option value="activos" <?php echo ($estado ?? '') === 'activos' ? 'selected' : ''; ?>>Activos</option>
                    <option value="inactivos" <?php echo ($estado ?? '') === 'inactivos' ? 'selected' : ''; ?>>Inactivos</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if (($busqueda ?? '') !== '' || ($estado ?? '') !== ''): ?>
                    <a href="index.php?modulo=usuarios" class="btn btn-outline-secondary">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Préstamos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-3">No se encontraron usuarios.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <?php
                            $activos = (int) ($usuario['prestamos_activos'] ?? 0);
                            $vencidos = (int) ($usuario['prestamos_vencidos'] ?? 0);
                            ?>
                            <tr class="<?php echo $vencidos > 0 ? 'table-danger' : ''; ?>">
                                <td><?php echo (int) $usuario['id_usuario']; ?></td>
                                <td class="fw-semibold">
                                    <?php echo htmlspecialchars($usuario['nombre']); ?>
                                    <?php if ($vencidos > 0): ?>
                                        <span class="badge text-bg-danger ms-1">Atraso</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($usuario['telefono']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['correo'] ?? '—'); ?></td>
                                <td>
                                    <span class="badge <?php echo $activos >= 3 ? 'text-bg-warning' : 'text-bg-light text-dark border'; ?>">
                                        <?php echo $activos; ?> / 3
                                    </span>
                                </td>
                                <td>
                                    <?php if ($usuario['activo']): ?>
                                        <span class="badge text-bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <a href="index.php?modulo=usuarios&pagina=detalle&id=<?php echo (int) $usuario['id_usuario']; ?>"
                                       class="btn btn-sm btn-outline-secondary">Ficha</a>
                                    <button class="btn btn-sm btn-outline-primary btn-editar-usuario"
                                        data-id="<?php echo $usuario['id_usuario']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                                        data-telefono="<?php echo htmlspecialchars($usuario['telefono']); ?>"
                                        data-correo="<?php echo htmlspecialchars($usuario['correo'] ?? ''); ?>">Editar</button>
                                    <?php if ($usuario['activo']): ?>
                                        <form method="POST" action="acciones.php" class="d-inline">
                    <?php echo campoCsrf(); ?>
                                            <input type="hidden" name="modulo" value="usuarios">
                                            <input type="hidden" name="accion" value="desactivar">
                                            <input type="hidden" name="id" value="<?php echo $usuario['id_usuario']; ?>">
                                            <button class="btn btn-sm btn-outline-warning">Desactivar</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="acciones.php" class="d-inline">
                    <?php echo campoCsrf(); ?>
                                            <input type="hidden" name="modulo" value="usuarios">
                                            <input type="hidden" name="accion" value="activar">
                                            <input type="hidden" name="id" value="<?php echo $usuario['id_usuario']; ?>">
                                            <button class="btn btn-sm btn-outline-success">Activar</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="acciones.php" class="d-inline" onsubmit="return confirm('¿Eliminar este usuario?')">
                    <?php echo campoCsrf(); ?>
                                        <input type="hidden" name="modulo" value="usuarios">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?php echo $usuario['id_usuario']; ?>">
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de usuarios: <?php echo count($usuarios); ?></p>
    </div>
</div>

<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="acciones.php" id="formUsuario">
                    <?php echo campoCsrf(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalUsuario">Nuevo usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="modulo" value="usuarios">
                    <input type="hidden" name="accion" value="guardar" id="accionUsuario">
                    <input type="hidden" name="id" id="idUsuario">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input class="form-control" name="nombre" id="nombreUsuario" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input class="form-control" name="telefono" id="telefonoUsuario" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input class="form-control" type="email" name="correo" id="correoUsuario">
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
document.querySelectorAll('.btn-editar-usuario').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('tituloModalUsuario').textContent = 'Editar usuario';
        document.getElementById('accionUsuario').value = 'editar';
        document.getElementById('idUsuario').value = btn.dataset.id;
        document.getElementById('nombreUsuario').value = btn.dataset.nombre;
        document.getElementById('telefonoUsuario').value = btn.dataset.telefono;
        document.getElementById('correoUsuario').value = btn.dataset.correo;
        new bootstrap.Modal(document.getElementById('modalUsuario')).show();
    });
});
document.getElementById('modalUsuario').addEventListener('hidden.bs.modal', () => {
    document.getElementById('tituloModalUsuario').textContent = 'Nuevo usuario';
    document.getElementById('accionUsuario').value = 'guardar';
    document.getElementById('formUsuario').reset();
});
</script>