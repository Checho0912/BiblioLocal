<?php
require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../includes/permisos.php';

class LibroController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Libro($conexion);
    }

    public function listar($filtros = []) {
        pedirSesion();
        return $this->modelo->listar($filtros);
    }

    public function obtenerGeneros() {
        pedirSesion();
        return $this->modelo->obtenerGeneros();
    }

    public function obtenerIdiomas() {
        pedirSesion();
        return $this->modelo->obtenerIdiomas();
    }

    public function buscar($id) {
        pedirSesion();
        return $this->modelo->buscar($id);
    }

    public function guardar($datos) {
        pedirSesion();
        return $this->modelo->guardar($datos);
    }

    public function guardarConEjemplares($datos, $cantidadEjemplares = 0) {
        pedirSesion();
        return $this->modelo->guardarConEjemplares($datos, $cantidadEjemplares);
    }

    public function editar($id, $datos) {
        pedirSesion();
        return $this->modelo->editar($id, $datos);
    }

    public function eliminar($id) {
        pedirSesion();
        return $this->modelo->eliminar($id);
    }
}
