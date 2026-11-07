<?php
class Libro {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar() {
        $sql = "SELECT * FROM libros ORDER BY titulo";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $sql = "SELECT * FROM libros WHERE id_libro = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos) {
        $sql = "INSERT INTO libros
                (titulo, autor, editorial, genero, idioma, anio_publicacion, descripcion)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            trim($datos['titulo']), trim($datos['autor']),
            trim($datos['editorial']), trim($datos['genero']),
            trim($datos['idioma']), ($datos['anio_publicacion'] ?? '') ?: null,
            ($datos['descripcion'] ?? '') ?: null
        ]);
        return $this->conexion->lastInsertId();
    }

    public function editar($id, $datos) {
        $sql = "UPDATE libros SET titulo = ?, autor = ?, editorial = ?,
                genero = ?, idioma = ?, anio_publicacion = ?, descripcion = ?
                WHERE id_libro = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([
            trim($datos['titulo']), trim($datos['autor']),
            trim($datos['editorial']), trim($datos['genero']),
            trim($datos['idioma']), ($datos['anio_publicacion'] ?? '') ?: null,
            ($datos['descripcion'] ?? '') ?: null, $id
        ]);
    }

    public function eliminar($id) {
        // Solo se borra un titulo si todavia no tiene ejemplares.
        $sql = "DELETE FROM libros WHERE id_libro = ?
                AND NOT EXISTS (
                    SELECT 1 FROM ejemplares WHERE ejemplares.id_libro = libros.id_libro
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }
}
