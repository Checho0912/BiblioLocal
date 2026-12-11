<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Personal</h1>
        <p class="text-secondary mb-0">Administración de las cuentas del personal bibliotecario.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPersonal">Agregar bibliotecario</button>
</div>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show py-2 small">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personal as $persona): ?>
                        <tr>
                            <td><?php echo (int) $persona['id_personal']; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($persona['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($persona['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($persona['correo']); ?></td>
                            <td><?php echo ucfirst($persona['rol']); ?></td>
                            <td>
                                <?php if ($persona['estado'] === 'activo'): ?>
                                    <span class="badge text-bg-success">Activo</span>
                                <?php elseif ($persona['estado'] === 'suspendido'): ?>
                                    <span class="badge text-bg-warning">Suspendido</span>
                                <?php else: ?>
                                    <span class="badge text-bg-danger">Eliminado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($persona['rol'] === 'bibliotecario' && $persona['estado'] !== 'eliminado'): ?>
                                    <button class="btn btn-sm btn-outline-primary btn-editar-personal"
                                        data-id="<?php echo $persona['id_personal']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($persona['nombre']); ?>"
                                        data-telefono="<?php echo htmlspecialchars($persona['telefono']); ?>">Editar</button>
                                    <?php if ($persona['estado'] === 'activo'): ?>
                                        <form method="POST" action="acciones.php" class="d-inline">
                    <?php echo campoCsrf(); ?>
                                            <input type="hidden" name="modulo" value="personal">
                                            <input type="hidden" name="accion" value="suspender">
                                            <input type="hidden" name="id" value="<?php echo $persona['id_personal']; ?>">
                                            <button class="btn btn-sm btn-outline-warning">Suspender</button>
                                        </form>
                                    <?php elseif ($persona['estado'] === 'suspendido'): ?>
                                        <form method="POST" action="acciones.php" class="d-inline">
                    <?php echo campoCsrf(); ?>
                                            <input type="hidden" name="modulo" value="personal">
                                            <input type="hidden" name="accion" value="activar">
                                            <input type="hidden" name="id" value="<?php echo $persona['id_personal']; ?>">
                                            <button class="btn btn-sm btn-outline-success">Activar</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($persona['estado'] !== 'eliminado'): ?>
                                        <form method="POST" action="acciones.php" class="d-inline" onsubmit="return confirm('¿Eliminar esta cuenta?')">
                    <?php echo campoCsrf(); ?>
                                            <input type="hidden" name="modulo" value="personal">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?php echo $persona['id_personal']; ?>">
                                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de personal: <?php echo count($personal); ?></p>
    </div>
</div>

<div class="modal fade" id="modalPersonal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="acciones.php" id="formPersonal">
                    <?php echo campoCsrf(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalPersonal">Agregar bibliotecario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="modulo" value="personal">
                    <input type="hidden" name="accion" value="guardar" id="accionPersonal">
                    <input type="hidden" name="id" id="idPersonal">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input class="form-control" name="nombre" id="nombrePersonal" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input class="form-control" name="telefono" id="telefonoPersonal" required>
                    </div>
                    <div class="mb-3" id="campoCorreoPersonal">
                        <label class="form-label">Correo electrónico</label>
                        <input class="form-control" type="email" name="correo" id="correoPersonal" required>
                    </div>
                    <div class="mb-3" id="campoContrasenaPersonal">
                        <label class="form-label">Contraseña inicial</label>
                        <input class="form-control" type="password" name="contrasena" id="contrasenaPersonal" required>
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
document.querySelectorAll('.btn-editar-personal').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('tituloModalPersonal').textContent = 'Editar personal';
        document.getElementById('accionPersonal').value = 'editar';
        document.getElementById('idPersonal').value = btn.dataset.id;
        document.getElementById('nombrePersonal').value = btn.dataset.nombre;
        document.getElementById('telefonoPersonal').value = btn.dataset.telefono;
        document.getElementById('campoCorreoPersonal').style.display = 'none';
        document.getElementById('correoPersonal').removeAttribute('required');
        document.getElementById('campoContrasenaPersonal').style.display = 'none';
        document.getElementById('contrasenaPersonal').removeAttribute('required');
        new bootstrap.Modal(document.getElementById('modalPersonal')).show();
    });
});
document.getElementById('modalPersonal').addEventListener('hidden.bs.modal', () => {
    document.getElementById('tituloModalPersonal').textContent = 'Agregar bibliotecario';
    document.getElementById('accionPersonal').value = 'guardar';
    document.getElementById('campoCorreoPersonal').style.display = '';
    document.getElementById('correoPersonal').setAttribute('required', '');
    document.getElementById('campoContrasenaPersonal').style.display = '';
    document.getElementById('contrasenaPersonal').setAttribute('required', '');
    document.getElementById('formPersonal').reset();
});
</script>