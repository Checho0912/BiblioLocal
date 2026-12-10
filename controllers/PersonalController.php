<?php
require_once __DIR__ . '/../models/Personal.php';
require_once __DIR__ . '/../includes/permisos.php';

class PersonalController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Personal($conexion);
    }

    public function listar($filtros = []) {
        pedirAdmin();
        return $this->modelo->listar($filtros);
    }

    public function buscar($id) {
        if (pedirSesion() !== (int) $id) {
            pedirAdmin();
        }
        return $this->modelo->buscar($id);
    }

    public function guardar($datos) {
        pedirAdmin();
        return $this->modelo->guardar($datos);
    }

    public function editarDatos($id, $nombre, $telefono) {
        pedirAdmin();
        return $this->modelo->editarDatos($id, $nombre, $telefono);
    }

    public function suspender($id) {
        pedirAdmin();
        return $this->modelo->suspender($id);
    }

    public function activar($id) {
        pedirAdmin();
        return $this->modelo->activar($id);
    }

    public function eliminar($id) {
        pedirAdmin();
        return $this->modelo->eliminar($id);
    }

    public function cambiarCorreo($id, $correo) {
        pedirMiCuenta($id);
        return $this->modelo->cambiarCorreo($id, $correo);
    }

    public function cambiarContrasena($id, $actual, $nueva) {
        pedirMiCuenta($id);
        return $this->modelo->cambiarContrasena($id, $actual, $nueva);
    }
}
