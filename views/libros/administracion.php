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

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <h2 class="h5 mb-0">Ejemplares (datos de ejemplo)</h2>
            <button class="btn btn-primary btn-sm" disabled>Añadir ejemplar</button>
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
                    <tr>
                        <td>LIB-000001</td>
                        <td>El Principito</td>
                        <td><span class="badge text-bg-success">Disponible</span></td>
                        <td><button class="btn btn-sm btn-outline-primary" disabled>Asignar</button></td>
                    </tr>
                    <tr class="table-danger">
                        <td>LIB-000002</td>
                        <td>El Principito</td>
                        <td><span class="badge text-bg-danger">Asignado</span></td>
                        <td><button class="btn btn-sm btn-outline-secondary" disabled>Desasignar</button></td>
                    </tr>
                    <tr>
                        <td>LIB-000003</td>
                        <td>1984</td>
                        <td><span class="badge text-bg-secondary">Deshabilitado</span></td>
                        <td><button class="btn btn-sm btn-outline-secondary" disabled>Habilitar</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="small text-secondary mb-0">Esta tabla es solamente una muestra visual. Los datos reales de ejemplares se conectarán después.</p>
    </div>
</div>
