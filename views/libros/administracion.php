<div class="mb-3">
    <h1 class="h3 mb-1">Libros</h1>
    <p class="text-secondary mb-0">Sección de administración de ejemplares.</p>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="index.php?modulo=libros&pagina=inicio">Inicio</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="index.php?modulo=libros&pagina=administracion">Administración</a>
    </li>
</ul>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show py-2 small">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <h2 class="h5 mb-0">Ejemplares</h2>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEjemplar">Añadir ejemplares</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Libro</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ejemplares as $ejemplar): ?>
                        <?php $estaPrestado = !empty($ejemplar['prestado']); ?>
                        <tr class="<?php echo $estaPrestado ? 'table-warning' : ''; ?>">
                            <td><?php echo htmlspecialchars($ejemplar['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($ejemplar['titulo']); ?></td>
                            <td>
                                <?php if (!$ejemplar['habilitado']): ?>
                                    <span class="badge text-bg-secondary">Deshabilitado</span>
                                <?php elseif ($estaPrestado): ?>
                                    <span class="badge text-bg-warning">Prestado</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Disponible</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($estaPrestado): ?>
                                    <span class="text-secondary small">En préstamo activo</span>
                                <?php else: ?>
                                    <?php if ($ejemplar['habilitado']): ?>
                                        <form method="POST" action="acciones.php" class="d-inline">
                                            <input type="hidden" name="modulo" value="ejemplares">
                                            <input type="hidden" name="accion" value="deshabilitar">
                                            <input type="hidden" name="id" value="<?php echo $ejemplar['id_ejemplar']; ?>">
                                            <button class="btn btn-sm btn-outline-warning">Deshabilitar</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="acciones.php" class="d-inline">
                                            <input type="hidden" name="modulo" value="ejemplares">
                                            <input type="hidden" name="accion" value="habilitar">
                                            <input type="hidden" name="id" value="<?php echo $ejemplar['id_ejemplar']; ?>">
                                            <button class="btn btn-sm btn-outline-success">Habilitar</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="acciones.php" class="d-inline" onsubmit="return confirm('¿Eliminar este ejemplar?')">
                                        <input type="hidden" name="modulo" value="ejemplares">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?php echo $ejemplar['id_ejemplar']; ?>">
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="small text-secondary mb-0">Total de ejemplares: <?php echo count($ejemplares); ?></p>
    </div>
</div>

<div class="modal fade" id="modalEjemplar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="acciones.php">
                <div class="modal-header">
                    <h5 class="modal-title">Añadir ejemplares</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="modulo" value="ejemplares">
                    <input type="hidden" name="accion" value="agregar">
                    <div class="mb-3">
                        <label class="form-label">Libro</label>
                        <select class="form-select" name="id_libro" required>
                            <option value="">Seleccionar libro</option>
                            <?php
                            require_once 'config/database.php';
                            $librosLista = $conexion->query("SELECT id_libro, titulo FROM libros ORDER BY titulo")->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($librosLista as $lib): ?>
                                <option value="<?php echo $lib['id_libro']; ?>"><?php echo htmlspecialchars($lib['titulo']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cantidad de ejemplares</label>
                        <input class="form-control" type="number" name="cantidad" min="1" max="100" value="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </div>
            </form>
        </div>
    </div>
</div>