<?php
require_once 'includes/permisos.php';
iniciarSesionSegura();

require_once 'config/database.php';
require_once 'controllers/AuthController.php';

$modulo = $_GET['modulo'] ?? (estaAutenticado() ? 'libros' : 'login');
$pagina = $_GET['pagina'] ?? 'inicio';

// Cierre de sesión (preferiblemente por POST con CSRF).
if ($modulo === 'logout') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            verificarCsrf();
            $authCtrl = new AuthController($conexion);
            $authCtrl->cerrarSesion();
            establecerFlash('success', 'Has cerrado sesión correctamente.');
        } catch (Exception $error) {
            establecerFlash('danger', $error->getMessage());
        }
        redirigir('index.php?modulo=login');
    }
    redirigir(estaAutenticado() ? 'index.php?modulo=libros' : 'index.php?modulo=login');
}

// Pantalla y autenticación de inicio de sesión (conserva views/login/inicio.php).
if ($modulo === 'login') {
    if (estaAutenticado() && sincronizarSesionConBd($conexion)) {
        if ((int) ($_SESSION['cambiar_contrasena'] ?? 0) === 1) {
            redirigir('index.php?modulo=perfil');
        }
        redirigir('index.php?modulo=libros');
    }

    $correo_ingresado = '';
    $error_login = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $correo_ingresado = trim((string) ($_POST['correo'] ?? ''));
        try {
            verificarCsrf();
            $authCtrl = new AuthController($conexion);
            $cuenta = $authCtrl->iniciarSesion($correo_ingresado, $_POST['contrasena'] ?? '');

            if ((int) $cuenta['cambiar_contrasena'] === 1) {
                establecerFlash('warning', 'Por seguridad, debes actualizar tu contraseña temporal antes de continuar.');
                redirigir('index.php?modulo=perfil');
            }

            establecerFlash('success', 'Bienvenido(a), ' . $cuenta['nombre'] . '.');
            redirigir('index.php?modulo=libros');
        } catch (PDOException $error) {
            $error_login = 'No fue posible validar tus credenciales en este momento.';
        } catch (Exception $error) {
            $error_login = $error->getMessage();
        }
    }

    $flashes = obtenerFlashes();
    $vista = 'views/login/inicio.php';
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar sesión · BiblioLocal</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="assets/css/estilos.css" rel="stylesheet">
    </head>
    <body class="login-page d-flex flex-column min-vh-100">
        <main class="container py-4 flex-grow-1 d-flex align-items-center">
            <div class="w-100">
                <?php require $vista; ?>
            </div>
        </main>
        <?php require 'views/comunes/footer.php'; ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/app.js"></script>
    </body>
    </html>
    <?php
    exit;
}

// Todo módulo interno requiere sesión activa verificada en base de datos.
if (!estaAutenticado() || !sincronizarSesionConBd($conexion)) {
    redirigir('index.php?modulo=login');
}

$idPersonalActual = (int) $_SESSION['id_personal'];
$rol = $_SESSION['rol'];
$nombre = $_SESSION['nombre'];
$correoActual = $_SESSION['correo'];
$debeCambiarContrasena = ((int) ($_SESSION['cambiar_contrasena'] ?? 0) === 1);

if ($debeCambiarContrasena && $modulo !== 'perfil') {
    establecerFlash('warning', 'Debes actualizar tu contraseña temporal antes de utilizar otros módulos.');
    redirigir('index.php?modulo=perfil');
}

$tituloPagina = 'BiblioLocal';
$urlActual = 'index.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '?modulo=' . urlencode($modulo));

switch ($modulo) {
    case 'libros':
        require_once 'controllers/LibroController.php';
        require_once 'controllers/EjemplarController.php';
        require_once 'controllers/UsuarioController.php';

        $libroCtrl = new LibroController($conexion);
        $ejemplarCtrl = new EjemplarController($conexion);
        $usuarioCtrl = new UsuarioController($conexion);

        if ($pagina === 'administracion') {
            $filtros = [
                'busqueda' => trim((string) ($_GET['busqueda'] ?? '')),
                'estado' => trim((string) ($_GET['estado'] ?? '')),
            ];
            $ejemplares = $ejemplarCtrl->listar($filtros);
            $librosCatalogo = $libroCtrl->listar();
            $usuariosDisponibles = $usuarioCtrl->listarDisponiblesParaPrestamo();
            $tituloPagina = 'Administración de ejemplares · BiblioLocal';
            $vista = 'views/libros/administracion.php';
        } else {
            $pagina = 'inicio';
            $filtros = [
                'busqueda' => trim((string) ($_GET['busqueda'] ?? '')),
                'genero' => trim((string) ($_GET['genero'] ?? '')),
                'idioma' => trim((string) ($_GET['idioma'] ?? '')),
                'disponibilidad' => trim((string) ($_GET['disponibilidad'] ?? '')),
            ];
            $libros = $libroCtrl->listar($filtros);
            $generos = $libroCtrl->obtenerGeneros();
            $idiomas = $libroCtrl->obtenerIdiomas();
            $ejemplaresPorLibro = $ejemplarCtrl->listarAgrupadosPorLibro();
            $usuariosDisponibles = $usuarioCtrl->listarDisponiblesParaPrestamo();
            $tituloPagina = 'Libros · BiblioLocal';
            $vista = 'views/libros/inicio.php';
        }
        break;

    case 'usuarios':
        require_once 'controllers/UsuarioController.php';
        require_once 'controllers/PrestamoController.php';
        require_once 'controllers/EjemplarController.php';

        $usuarioCtrl = new UsuarioController($conexion);
        $prestamoCtrl = new PrestamoController($conexion);
        $ejemplarCtrl = new EjemplarController($conexion);

        if ($pagina === 'detalle') {
            $idUsuario = (int) ($_GET['id'] ?? 0);
            $usuarioDetalle = $usuarioCtrl->buscar($idUsuario);
            if (!$usuarioDetalle) {
                http_response_code(404);
                $vista = 'views/comunes/no_encontrado.php';
            } else {
                $prestamosUsuario = $prestamoCtrl->listarPorUsuario($idUsuario);
                $prestamosActivos = array_values(array_filter(
                    $prestamosUsuario,
                    fn($p) => $p['fecha_devolucion'] === null
                ));
                $prestamosHistorial = array_values(array_filter(
                    $prestamosUsuario,
                    fn($p) => $p['fecha_devolucion'] !== null
                ));
                $ejemplaresDisponibles = $ejemplarCtrl->listarDisponibles();
                $tituloPagina = $usuarioDetalle['nombre'] . ' · Usuarios · BiblioLocal';
                $vista = 'views/usuarios/detalle.php';
            }
        } else {
            $pagina = 'inicio';
            $filtros = [
                'busqueda' => trim((string) ($_GET['busqueda'] ?? '')),
                'estado' => trim((string) ($_GET['estado'] ?? '')),
            ];
            $usuarios = $usuarioCtrl->listar($filtros);
            $tituloPagina = 'Usuarios · BiblioLocal';
            $vista = 'views/usuarios/inicio.php';
        }
        break;

    case 'prestamos':
        require_once 'controllers/PrestamoController.php';
        require_once 'controllers/UsuarioController.php';
        require_once 'controllers/EjemplarController.php';

        $prestamoCtrl = new PrestamoController($conexion);
        $usuarioCtrl = new UsuarioController($conexion);
        $ejemplarCtrl = new EjemplarController($conexion);

        $filtros = [
            'busqueda' => trim((string) ($_GET['busqueda'] ?? '')),
            'estado' => trim((string) ($_GET['estado'] ?? '')),
        ];
        $prestamos = $prestamoCtrl->listar($filtros);
        $resumenPrestamos = $prestamoCtrl->obtenerResumen();
        $usuariosDisponibles = $usuarioCtrl->listarDisponiblesParaPrestamo();
        $ejemplaresDisponibles = $ejemplarCtrl->listarDisponibles();
        $tituloPagina = 'Préstamos · BiblioLocal';
        $vista = 'views/prestamos/inicio.php';
        break;

    case 'perfil':
        require_once 'controllers/PersonalController.php';

        $controlador = new PersonalController($conexion);
        $perfil = $controlador->buscar($idPersonalActual);
        $tituloPagina = 'Mi perfil · BiblioLocal';
        $vista = 'views/perfil/inicio.php';
        break;

    case 'personal':
        if ($rol === 'administrador') {
            require_once 'controllers/PersonalController.php';

            $controlador = new PersonalController($conexion);
            $filtros = [
                'busqueda' => trim((string) ($_GET['busqueda'] ?? '')),
                'estado' => trim((string) ($_GET['estado'] ?? '')),
            ];
            $personal = $controlador->listar($filtros);
            $tituloPagina = 'Personal · BiblioLocal';
            $vista = 'views/personal/inicio.php';
        } else {
            http_response_code(403);
            $tituloPagina = 'Acceso denegado · BiblioLocal';
            $vista = 'views/comunes/sin_acceso.php';
        }
        break;

    default:
        http_response_code(404);
        $tituloPagina = 'No encontrado · BiblioLocal';
        $vista = 'views/comunes/no_encontrado.php';
        break;
}

$flashes = obtenerFlashes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($tituloPagina); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/estilos.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <?php require 'views/comunes/navbar.php'; ?>

    <main class="container py-4 flex-grow-1">
        <?php require 'views/comunes/alertas.php'; ?>
        <?php require $vista; ?>
    </main>

    <?php require 'views/comunes/modal_confirmar.php'; ?>
    <?php require 'views/comunes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
