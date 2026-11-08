<?php

session_start();
$_SESSION['id_personal'] = 1;
$_SESSION['rol'] = 'administrador';

$modulo = $_GET['modulo'] ?? 'libros';
$pagina = $_GET['pagina'] ?? 'inicio';

// Por ahora usamos un rol de prueba. Luego lo tomaremos de la sesion.
$rol = 'administrador';
$nombre = 'Laura Méndez Vargas';

switch ($modulo) {
    case 'libros':
        if ($pagina === 'administracion') {
            require_once 'config/database.php';
            require_once 'controllers/EjemplarController.php';

            $controlador = new EjemplarController($conexion);
            $ejemplares = $controlador->listar();
            $vista = 'views/libros/administracion.php';
        } else {
            require_once 'config/database.php';
            require_once 'controllers/LibroController.php';

            $controlador = new LibroController($conexion);
            $libros = $controlador->listar();
            $pagina = 'inicio';
            $vista = 'views/libros/inicio.php';
        }
        break;

    case 'usuarios':
        require_once 'config/database.php';
        require_once 'controllers/UsuarioController.php';

        $controlador = new UsuarioController($conexion);
        $usuarios = $controlador->listar();
        $vista = 'views/usuarios/inicio.php';
        break;

    case 'prestamos':
        require_once 'config/database.php';
        require_once 'controllers/PrestamoController.php';

        $controlador = new PrestamoController($conexion);
        $prestamos = $controlador->listar();
        $vista = 'views/prestamos/inicio.php';
        break;

    case 'perfil':
        $vista = 'views/perfil/inicio.php';
        break;

    case 'personal':
        if ($rol === 'administrador') {
            require_once 'config/database.php';
            require_once 'controllers/PersonalController.php';

            $controlador = new PersonalController($conexion);
            $personal = $controlador->listar();
            $vista = 'views/personal/inicio.php';
        } else {
            http_response_code(403);
            $vista = 'views/comunes/sin_acceso.php';
        }
        break;

    default:
        http_response_code(404);
        $vista = 'views/comunes/no_encontrado.php';
        break;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioLocal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/estilos.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <?php require 'views/comunes/navbar.php'; ?>

    <main class="container py-4 flex-grow-1">
        <?php require $vista; ?>
    </main>

    <?php require 'views/comunes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>