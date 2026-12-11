<?php
require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../includes/permisos.php';

class PrestamoController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Prestamo($conexion);
    }

    public function listar($busqueda = '', $estado = '') {
        pedirSesion();
        return $this->modelo->listar($busqueda, $estado);
    }

    public function buscar($id) {
        pedirSesion();
        return $this->modelo->buscar($id);
    }

    public function listarPorUsuario($idUsuario) {
        pedirSesion();
        return $this->modelo->listarPorUsuario($idUsuario);
    }

    public function asignar($idUsuario, $idEjemplar) {
        $idPersonal = pedirSesion();
        return $this->modelo->asignar($idUsuario, $idEjemplar, $idPersonal);
    }

    public function devolver($id) {
        pedirSesion();
        return $this->modelo->devolver($id);
    }
}
