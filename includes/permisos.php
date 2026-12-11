<?php
function pedirSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['id_personal'])) {
        throw new Exception('Debes iniciar sesion.');
    }

    return (int) $_SESSION['id_personal'];
}

// Si la cuenta fue suspendida o eliminada, ya no puede seguir usando el sistema.
function verificarSesion($conexion) {
    $consulta = $conexion->prepare("SELECT nombre, rol, estado FROM personal WHERE id_personal = ?");
    $consulta->execute([pedirSesion()]);
    $cuenta = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$cuenta || $cuenta['estado'] !== 'activo') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?modulo=login');
        exit;
    }
    $_SESSION['rol'] = $cuenta['rol'];
    $_SESSION['nombre'] = $cuenta['nombre'];
}

function pedirAdmin() {
    pedirSesion();
    if (($_SESSION['rol'] ?? '') !== 'administrador') {
        throw new Exception('Solo el administrador puede hacer esto.');
    }
}

function pedirMiCuenta($id) {
    if (pedirSesion() !== (int) $id) {
        throw new Exception('Solo puedes modificar tu cuenta.');
    }
}
