<?php
class Ejemplar {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

   public function listar() {
        $sql = "SELECT e.*, l.titulo,
                CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                (SELECT p.id_prestamo FROM prestamos p
                    WHERE p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL
                    ORDER BY p.id_prestamo DESC LIMIT 1) AS id_prestamo,
                EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL
                ) AS prestado
                FROM ejemplares e
                JOIN libros l ON l.id_libro = e.id_libro
                ORDER BY l.titulo, e.id_ejemplar";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function listarPorLibro($idLibro) {
        $sql = "SELECT e.*,
                CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                (SELECT p.id_prestamo FROM prestamos p
                    WHERE p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL
                    ORDER BY p.id_prestamo DESC LIMIT 1) AS id_prestamo,
                EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL
                ) AS prestado
                FROM ejemplares e WHERE e.id_libro = ?
                ORDER BY e.id_ejemplar";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idLibro]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $sql = "SELECT * FROM ejemplares WHERE id_ejemplar = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function agregar($idLibro, $cantidad) {
        $cantidad = (int) $cantidad;
        if ($cantidad < 1 || $cantidad > 100) {
            throw new Exception('La cantidad debe estar entre 1 y 100.');
        }

        $ids = [];
        $this->conexion->beginTransaction();
        try {
            $consulta = $this->conexion->prepare(
                "INSERT INTO ejemplares (id_libro) VALUES (?)"
            );
            for ($i = 0; $i < $cantidad; $i++) {
                $consulta->execute([$idLibro]);
                $ids[] = $this->conexion->lastInsertId();
            }
            $this->conexion->commit();
            return $ids;
        } catch (Exception $error) {
            $this->conexion->rollBack();
            throw $error;
        }
    }

    public function deshabilitar($id) {
        // No se deshabilita un ejemplar mientras este prestado.
        $sql = "UPDATE ejemplares SET habilitado = 0
                WHERE id_ejemplar = ? AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = ejemplares.id_ejemplar
                    AND p.fecha_devolucion IS NULL
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function habilitar($id) {
        $consulta = $this->conexion->prepare(
            "UPDATE ejemplares SET habilitado = 1 WHERE id_ejemplar = ?"
        );
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function eliminar($id) {
        // Un ejemplar con historial de prestamos no se borra.
        $sql = "DELETE FROM ejemplares WHERE id_ejemplar = ?
                AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = ejemplares.id_ejemplar
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }
}
