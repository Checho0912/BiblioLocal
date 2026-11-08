<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Personal</h1>
        <p class="text-secondary mb-0">Administración de las cuentas del personal bibliotecario.</p>
    </div>
    <button class="btn btn-primary" disabled>Agregar bibliotecario</button>
</div>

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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-secondary small mb-0">Total de personal: <?php echo count($personal); ?></p>
    </div>
</div>