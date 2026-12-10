<?php

function iniciarSesionSegura(): void {
    if (session_status() === PHP_SESSION_NONE) {
        if (!headers_sent()) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        session_start();
    }
}

function estaAutenticado(): bool {
    iniciarSesionSegura();
    return !empty($_SESSION['id_personal']);
}

function pedirSesion(): int {
    iniciarSesionSegura();

    if (empty($_SESSION['id_personal'])) {
        throw new Exception('Debes iniciar sesión para continuar.');
    }

    return (int) $_SESSION['id_personal'];
}

function pedirAdmin(): void {
    pedirSesion();
    if (($_SESSION['rol'] ?? '') !== 'administrador') {
        throw new Exception('Solo el administrador puede realizar esta acción.');
    }
}

function pedirMiCuenta($id): void {
    if (pedirSesion() !== (int) $id) {
        throw new Exception('Solo puedes modificar tu propia cuenta.');
    }
}

function sincronizarSesionConBd(PDO $conexion): bool {
    if (!estaAutenticado()) {
        return false;
    }

    $consulta = $conexion->prepare(
        "SELECT id_personal, nombre, telefono, correo, rol, estado, cambiar_contrasena
         FROM personal
         WHERE id_personal = ?"
    );
    $consulta->execute([(int) $_SESSION['id_personal']]);
    $cuenta = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$cuenta || $cuenta['estado'] !== 'activo') {
        $motivo = (!$cuenta || $cuenta['estado'] === 'eliminado')
            ? 'Tu cuenta ya no tiene acceso al sistema.'
            : 'Tu cuenta fue suspendida. Contacta al administrador.';

        $_SESSION = [];
        session_regenerate_id(true);
        establecerFlash('danger', $motivo);
        return false;
    }

    $_SESSION['id_personal'] = (int) $cuenta['id_personal'];
    $_SESSION['nombre'] = $cuenta['nombre'];
    $_SESSION['telefono'] = $cuenta['telefono'];
    $_SESSION['correo'] = $cuenta['correo'];
    $_SESSION['rol'] = $cuenta['rol'];
    $_SESSION['cambiar_contrasena'] = (int) $cuenta['cambiar_contrasena'];

    return true;
}

function csrfToken(): string {
    iniciarSesionSegura();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfInput(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verificarCsrf(): void {
    iniciarSesionSegura();
    $enviado = $_POST['csrf_token'] ?? '';
    $actual = $_SESSION['csrf_token'] ?? '';

    if (!is_string($enviado) || $actual === '' || !hash_equals($actual, $enviado)) {
        throw new Exception('La sesión del formulario expiró o no es válida. Intenta nuevamente.');
    }
}

function establecerFlash(string $tipo, string $mensaje): void {
    iniciarSesionSegura();
    $_SESSION['flashes'][] = [
        'tipo' => $tipo,
        'mensaje' => $mensaje,
    ];
}

function obtenerFlashes(): array {
    iniciarSesionSegura();
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirigir(string $url): void {
    header('Location: ' . $url);
    exit;
}

function construirUrlRetorno(string $porDefecto): string {
    $origen = trim((string) ($_POST['origen'] ?? ''));
    if ($origen !== '' && !preg_match('/[\r\n]/', $origen) && str_starts_with($origen, 'index.php')) {
        return $origen;
    }
    return $porDefecto;
}
