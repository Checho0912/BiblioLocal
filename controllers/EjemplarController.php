<?php
require_once __DIR__ . '/../models/Ejemplar.php';
require_once __DIR__ . '/../includes/permisos.php';

class EjemplarController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Ejemplar($conexion);
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function listarPorLibro($idLibro) {
        return $this->modelo->listarPorLibro($idLibro);
    }

    public function buscar($id) {
        return $this->modelo->buscar($id);
    }

    public function agregar($idLibro, $cantidad) {
        pedirSesion();
        return $this->modelo->agregar($idLibro, $cantidad);
    }

    public function deshabilitar($id) {
        pedirSesion();
        return $this->modelo->deshabilitar($id);
    }

    public function habilitar($id) {
        pedirSesion();
        return $this->modelo->habilitar($id);
    }

    public function eliminar($id) {
        pedirSesion();
        return $this->modelo->eliminar($id);
    }
}
