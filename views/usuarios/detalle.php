<?php
$activos = 0;
foreach ($prestamosUsuario as $p) {
    if ($p['fecha_devolucion'] === null) {
        $activos++;
    }
}
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1"><?php echo htmlspecialchars($usuarioDetalle['nombre']); ?></h1>
        <p class="text-secondary mb-0">
            Tel: <?php echo htmlspecialchars($usuarioDetalle['telefono']); ?>
            · Correo: <?php echo htmlspecialchars($usuarioDetalle['correo'] ?? 'Sin registrar'); ?>
            · Préstamos activos: <strong><?php echo $activos; ?> / 3</strong>
        </p>
    </div>
    <a href="index.php?modulo=usuarios" class="btn btn-outline-secondary">Volver a usuarios</a>
</div>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show py-2 small">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Préstamos asignados e historial</h2>
        <?php if (empty($prestamosUsuario)): ?>
            <p class="text-secondary mb-0">Este usuario no tiene préstamos registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Libro</th>
                            <th>Asignación</th>
                            <th>Límite</th>
                            <th>Devolución</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamosUsuario as $prestamo): ?>
                            <tr class="<?php echo $prestamo['estado'] === 'Vencido' ? 'table-danger' : ''; ?>">
                                <td><?php echo htmlspecialchars($prestamo['codigo']); ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($prestamo['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_asignacion']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_limite']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion'] ?? '—'); ?></td>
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
                    <?php echo campoCsrf(); ?>
                                            <input type="hidden" name="modulo" value="prestamos">
                                            <input type="hidden" name="accion" value="devolver">
                                            <input type="hidden" name="id" value="<?php echo (int) $prestamo['id_prestamo']; ?>">
                                            <input type="hidden" name="volver_usuario" value="<?php echo (int) $usuarioDetalle['id_usuario']; ?>">
                                            <button class="btn btn-sm btn-outline-success">Devolver</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
