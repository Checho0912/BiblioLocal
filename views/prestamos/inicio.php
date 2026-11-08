<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Préstamos</h1>
        <p class="text-secondary mb-0">Historial de asignaciones y devoluciones de libros.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Libro</th>
                        <th>Código</th>
                        <th>Fecha asignación</th>
                        <th>Fecha límite</th>
                        <th>Devolución</th>
                        <th>Estado</th>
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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de préstamos: <?php echo count($prestamos); ?></p>
    </div>
</div>