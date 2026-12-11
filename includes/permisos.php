<?php
function pedirSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['id_personal'])) {
        throw new Exception('Debes iniciar sesión.');
    }
    return (int) $_SESSION['id_personal'];
}

// Revisamos el estado de la cuenta en cada solicitud.
function verificarSesion($conexion) {
    $consulta = $conexion->prepare(
        "SELECT id_personal, nombre, rol, estado, cambiar_contrasena FROM personal WHERE id_personal = ?"
    );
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
    return $cuenta;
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

function tokenCsrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campoCsrf() {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(tokenCsrf(), ENT_QUOTES, 'UTF-8') . '">';
}

function verificarCsrf() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !is_string($_POST['csrf'] ?? null) ||
        !hash_equals(tokenCsrf(), $_POST['csrf'])) {
        http_response_code(403);
        exit('Solicitud inválida. Vuelve al formulario e inténtalo de nuevo.');
    }
}
