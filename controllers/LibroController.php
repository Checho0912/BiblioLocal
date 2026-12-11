<?php
require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../includes/permisos.php';

class LibroController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Libro($conexion);
    }

    public function listar($busqueda = '', $genero = '', $idioma = '', $disponibilidad = '') {
        return $this->modelo->listar($busqueda, $genero, $idioma, $disponibilidad);
    }

    public function obtenerGeneros() {
        return $this->modelo->obtenerGeneros();
    }

    public function obtenerIdiomas() {
        return $this->modelo->obtenerIdiomas();
    }

    public function buscar($id) {
        return $this->modelo->buscar($id);
    }

    public function guardar($datos) {
        pedirSesion();
        return $this->modelo->guardar($datos);
    }

    public function guardarConEjemplares($datos, $cantidad) {
        pedirSesion();
        return $this->modelo->guardarConEjemplares($datos, $cantidad);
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
