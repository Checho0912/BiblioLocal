<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Préstamos</h1>
        <p class="text-secondary mb-0">Historial de asignaciones y devoluciones de libros.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPrestamo">Nuevo préstamo</button>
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
            <input type="hidden" name="modulo" value="prestamos">
            <div class="col-md-6">
                <input class="form-control" type="search" name="busqueda"
                       value="<?php echo htmlspecialchars($busqueda ?? ''); ?>"
                       placeholder="Buscar por usuario, libro o código LIB-...">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="Pendiente" <?php echo ($estado ?? '') === 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="Vencido" <?php echo ($estado ?? '') === 'Vencido' ? 'selected' : ''; ?>>Vencido</option>
                    <option value="Devuelto" <?php echo ($estado ?? '') === 'Devuelto' ? 'selected' : ''; ?>>Devuelto</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <?php if (($busqueda ?? '') !== '' || ($estado ?? '') !== ''): ?>
                    <a href="index.php?modulo=prestamos" class="btn btn-outline-secondary">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Libro</th>
                        <th>Código</th>
                        <th>Asignación</th>
                        <th>Límite</th>
                        <th>Devolución</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestamos as $prestamo): ?>
                        <tr class="<?php echo $prestamo['estado'] === 'Vencido' ? 'table-danger' : ''; ?>">
                            <td><?php echo (int) $prestamo['id_prestamo']; ?></td>
                            <td><?php echo htmlspecialchars($prestamo['usuario']); ?></td>
                            <td><?php echo htmlspecialchars($prestamo['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($prestamo['codigo']); ?></td>
                            <td><?php echo $prestamo['fecha_asignacion']; ?></td>
                            <td><?php echo $prestamo['fecha_limite']; ?></td>
                            <td><?php echo $prestamo['fecha_devolucion'] ?? '—'; ?></td>
                            <td>
                                <?php if ($prestamo['estado'] === 'Devuelto'): ?>
                                    <span class="badge text-bg-success">Devuelto</span>
                                <?php elseif ($prestamo['estado'] === 'Vencido'): ?>
                                    <span class="badge text-bg-danger">Vencido</span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning">Pendiente</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($prestamo['estado'] !== 'Devuelto'): ?>
                                    <form method="POST" action="acciones.php" class="d-inline">
                                        <input type="hidden" name="modulo" value="prestamos">
                                        <input type="hidden" name="accion" value="devolver">
                                        <input type="hidden" name="id" value="<?php echo $prestamo['id_prestamo']; ?>">
                                        <button class="btn btn-sm btn-outline-success">Devolver</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de préstamos: <?php echo count($prestamos); ?></p>
    </div>
</div>

<div class="modal fade" id="modalPrestamo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="acciones.php">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo préstamo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="modulo" value="prestamos">
                    <input type="hidden" name="accion" value="asignar">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <select class="form-select" name="id_usuario" required>
                            <option value="">Seleccionar usuario</option>
                            <?php
                            require_once 'config/database.php';
                            $usuariosLista = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE activo = 1 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($usuariosLista as $u): ?>
                                <option value="<?php echo $u['id_usuario']; ?>"><?php echo htmlspecialchars($u['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ejemplar</label>
                        <select class="form-select" name="id_ejemplar" required>
                            <option value="">Seleccionar ejemplar</option>
                            <?php
                            $ejemplaresLista = $conexion->query(
                                "SELECT e.id_ejemplar, l.titulo,
                                 CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo
                                 FROM ejemplares e
                                 JOIN libros l ON l.id_libro = e.id_libro
                                 WHERE e.habilitado = 1
                                 AND NOT EXISTS (
                                     SELECT 1 FROM prestamos p
                                     WHERE p.id_ejemplar = e.id_ejemplar
                                     AND p.fecha_devolucion IS NULL
                                 )
                                 ORDER BY l.titulo, e.id_ejemplar"
                            )->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($ejemplaresLista as $ej): ?>
                                <option value="<?php echo $ej['id_ejemplar']; ?>"><?php echo htmlspecialchars($ej['codigo'] . ' — ' . $ej['titulo']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Asignar</button>
                </div>
            </form>
        </div>
    </div>
</div>