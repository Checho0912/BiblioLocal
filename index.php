<?php
session_start();
require_once 'includes/permisos.php';

$modulo = $_GET['modulo'] ?? 'libros';
$pagina = $_GET['pagina'] ?? 'inicio';

if ($modulo === 'logout') {
    verificarCsrf();
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?modulo=login');
    exit;
}

if ($modulo === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarCsrf();
        require_once 'config/database.php';
        $correo = trim($_POST['correo'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        $consulta = $conexion->prepare(
            "SELECT id_personal, nombre, correo, contrasena_hash, rol, estado
             FROM personal WHERE correo = ?"
        );
        $consulta->execute([$correo]);
        $cuenta = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($cuenta && password_verify($contrasena, $cuenta['contrasena_hash'])) {
            if ($cuenta['estado'] !== 'activo') {
                $error_login = 'Tu cuenta está suspendida o eliminada.';
            } else {
                session_regenerate_id(true);
                unset($_SESSION['csrf']);
                $_SESSION['id_personal'] = (int) $cuenta['id_personal'];
                $_SESSION['rol'] = $cuenta['rol'];
                $_SESSION['nombre'] = $cuenta['nombre'];
                header('Location: index.php?modulo=libros');
                exit;
            }
        } else {
            $error_login = 'Correo o contraseña incorrectos.';
        }
    }

    $vista = 'views/login/inicio.php';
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
        <main class="container py-4 flex-grow-1">
            <?php require $vista; ?>
        </main>
        <footer class="border-top bg-white py-3 mt-auto">
            <div class="container text-center text-secondary small">
                BiblioLocal · Proyecto académico
            </div>
        </footer>
    </body>
    </html>
    <?php
    exit;
}

if (empty($_SESSION['id_personal'])) {
    header('Location: index.php?modulo=login');
    exit;
}

require_once 'config/database.php';
$cuenta = verificarSesion($conexion);
if ($cuenta['cambiar_contrasena'] && $modulo !== 'perfil') {
    header('Location: index.php?modulo=perfil');
    exit;
}
$rol = $_SESSION['rol'];
$nombre = $_SESSION['nombre'];

switch ($modulo) {
    case 'libros':
        if ($pagina === 'administracion') {
            require_once 'config/database.php';
            require_once 'controllers/EjemplarController.php';

            $controlador = new EjemplarController($conexion);
            $ejemplares = $controlador->listar();
            require_once 'controllers/LibroController.php';
            $librosLista = (new LibroController($conexion))->listar();
            $vista = 'views/libros/administracion.php';
        } else {
            require_once 'config/database.php';
            require_once 'controllers/LibroController.php';
            require_once 'controllers/EjemplarController.php';

            $busqueda = trim($_GET['busqueda'] ?? '');
            $genero = trim($_GET['genero'] ?? '');
            $idioma = trim($_GET['idioma'] ?? '');
            $disponibilidad = trim($_GET['disponibilidad'] ?? '');

            $controlador = new LibroController($conexion);
            $ejemplarControlador = new EjemplarController($conexion);

            $libros = $controlador->listar($busqueda, $genero, $idioma, $disponibilidad);
            $generos = $controlador->obtenerGeneros();
            $idiomas = $controlador->obtenerIdiomas();

            $ejemplaresPorLibro = [];
            foreach ($ejemplarControlador->listar() as $copia) {
                $ejemplaresPorLibro[$copia['id_libro']][] = $copia;
            }
            require_once 'controllers/UsuarioController.php';
            $usuariosActivos = (new UsuarioController($conexion))->listar('', 'activos');

            $pagina = 'inicio';
            $vista = 'views/libros/inicio.php';
        }
        break;

    case 'usuarios':
        require_once 'config/database.php';
        require_once 'controllers/UsuarioController.php';

        $controlador = new UsuarioController($conexion);

        if ($pagina === 'detalle' && !empty($_GET['id'])) {
            require_once 'controllers/PrestamoController.php';
            $usuarioDetalle = $controlador->buscar((int) $_GET['id']);
            if ($usuarioDetalle) {
                $prestamoControlador = new PrestamoController($conexion);
                $prestamosUsuario = $prestamoControlador->listarPorUsuario((int) $_GET['id']);
                $vista = 'views/usuarios/detalle.php';
            } else {
                http_response_code(404);
                $vista = 'views/comunes/no_encontrado.php';
            }
        } else {
            $busqueda = trim($_GET['busqueda'] ?? '');
            $estado = trim($_GET['estado'] ?? '');
            $usuarios = $controlador->listar($busqueda, $estado);
            $vista = 'views/usuarios/inicio.php';
        }
        break;

    case 'prestamos':
        require_once 'config/database.php';
        require_once 'controllers/PrestamoController.php';

        $busqueda = trim($_GET['busqueda'] ?? '');
        $estado = trim($_GET['estado'] ?? '');
        $controlador = new PrestamoController($conexion);
        $prestamos = $controlador->listar($busqueda, $estado);
        require_once 'controllers/UsuarioController.php';
        require_once 'controllers/EjemplarController.php';
        $usuariosLista = (new UsuarioController($conexion))->listar('', 'activos');
        $ejemplaresLista = array_filter((new EjemplarController($conexion))->listar(), function ($e) {
            return $e['habilitado'] && !$e['prestado'];
        });
        $vista = 'views/prestamos/inicio.php';
        break;

    case 'perfil':
        require_once 'config/database.php';
        require_once 'controllers/PersonalController.php';

        $controlador = new PersonalController($conexion);
        $perfil = $controlador->buscar($_SESSION['id_personal']);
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
    <script src="assets/js/validaciones.js"></script>
</body>
</html>