<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Usuarios</h1>
        <p class="text-secondary mb-0">Personas registradas para el préstamo de libros.</p>
    </div>
    <button class="btn btn-primary" disabled>Nuevo usuario</button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <input class="form-control mb-3" type="search" placeholder="Buscar usuario (próximamente)" disabled>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Libros asignados</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-danger">
                        <td>María Solís Herrera</td>
                        <td>0000-0001</td>
                        <td>2 de 3 · Tiene un vencido</td>
                        <td><span class="badge text-bg-success">Activo</span></td>
                        <td><button class="btn btn-sm btn-outline-primary" disabled>Detalles</button></td>
                    </tr>
                    <tr>
                        <td>José Rodríguez Mora</td>
                        <td>0000-0002</td>
                        <td>1 de 3</td>
                        <td><span class="badge text-bg-success">Activo</span></td>
                        <td><button class="btn btn-sm btn-outline-primary" disabled>Detalles</button></td>
                    </tr>
                    <tr>
                        <td>Ana Lucía Jiménez Castro</td>
                        <td>0000-0003</td>
                        <td>0 de 3</td>
                        <td><span class="badge text-bg-success">Activo</span></td>
                        <td><button class="btn btn-sm btn-outline-primary" disabled>Detalles</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="small text-secondary mb-0">Datos quemados para diseñar la vista. Todavía no se consultan los usuarios de MySQL.</p>
    </div>
</div>
