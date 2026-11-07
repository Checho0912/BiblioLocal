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
