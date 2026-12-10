<div class="mb-4">
    <h1 class="h3 mb-1">Mi perfil</h1>
    <p class="text-secondary mb-0">Información de la cuenta del personal.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input class="form-control" value="<?php echo htmlspecialchars($perfil['nombre']); ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input class="form-control" value="<?php echo htmlspecialchars($perfil['telefono']); ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo electrónico</label>
                <input class="form-control" value="<?php echo htmlspecialchars($perfil['correo']); ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Rol</label>
                <input class="form-control" value="<?php echo ucfirst($perfil['rol']); ?>" disabled>
            </div>
        </div>
        <p class="small text-secondary mt-3 mb-0">El nombre y teléfono los modifica un administrador. El correo y contraseña se podrán cambiar próximamente.</p>
    </div>
</div>