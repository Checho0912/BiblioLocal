<?php
require_once __DIR__ . '/../models/Personal.php';
require_once __DIR__ . '/../includes/permisos.php';

class AuthController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Personal($conexion);
    }

    public function iniciarSesion($correo, $contrasena) {
        $cuenta = $this->modelo->autenticar($correo, $contrasena);

        iniciarSesionSegura();
        session_regenerate_id(true);

        $_SESSION['id_personal'] = (int) $cuenta['id_personal'];
        $_SESSION['nombre'] = $cuenta['nombre'];
        $_SESSION['telefono'] = $cuenta['telefono'];
        $_SESSION['correo'] = $cuenta['correo'];
        $_SESSION['rol'] = $cuenta['rol'];
        $_SESSION['cambiar_contrasena'] = (int) $cuenta['cambiar_contrasena'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return $cuenta;
    }

    public function cerrarSesion(): void {
        iniciarSesionSegura();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
