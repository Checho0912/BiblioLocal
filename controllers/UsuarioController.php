<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../includes/permisos.php';

class UsuarioController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Usuario($conexion);
    }

    public function listar($filtros = []) {
        pedirSesion();
        return $this->modelo->listar($filtros);
    }

    public function listarDisponiblesParaPrestamo() {
        pedirSesion();
        return $this->modelo->listarDisponiblesParaPrestamo();
    }

    public function buscar($id) {
        pedirSesion();
        return $this->modelo->buscar($id);
    }

    public function guardar($datos) {
        pedirSesion();
        return $this->modelo->guardar($datos);
    }

    public function editar($id, $datos) {
        pedirSesion();
        return $this->modelo->editar($id, $datos);
    }

    public function desactivar($id) {
        pedirSesion();
        return $this->modelo->desactivar($id);
    }

    public function activar($id) {
        pedirSesion();
        return $this->modelo->activar($id);
    }

    public function eliminar($id) {
        pedirSesion();
        return $this->modelo->eliminar($id);
    }
}
