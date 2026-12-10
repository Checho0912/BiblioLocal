<?php if (!empty($flashes)): ?>
    <?php foreach ($flashes as $flash): ?>
        <?php
        $tipo = $flash['tipo'] ?? 'info';
        $icono = match ($tipo) {
            'success' => 'bi-check-circle-fill',
            'danger' => 'bi-exclamation-triangle-fill',
            'warning' => 'bi-exclamation-circle-fill',
            default => 'bi-info-circle-fill',
        };
        ?>
        <div class="alert alert-<?php echo e($tipo); ?> alert-dismissible fade show shadow-sm d-flex align-items-center gap-2" role="alert">
            <i class="bi <?php echo $icono; ?>"></i>
            <div><?php echo e($flash['mensaje'] ?? ''); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show shadow-sm d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-info-circle-fill"></i>
        <div><?php echo e($_GET['msg']); ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>
