<?php
class Usuario {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar() {
        return $this->conexion->query(
            "SELECT * FROM usuarios ORDER BY nombre"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $consulta = $this->conexion->prepare(
            "SELECT * FROM usuarios WHERE id_usuario = ?"
        );
        $consulta->execute([$id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos) {
        $sql = "INSERT INTO usuarios (nombre, telefono, correo) VALUES (?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            trim($datos['nombre']), trim($datos['telefono']),
            trim($datos['correo'] ?? '') ?: null
        ]);
        return $this->conexion->lastInsertId();
    }

    public function editar($id, $datos) {
        $sql = "UPDATE usuarios SET nombre = ?, telefono = ?, correo = ?
                WHERE id_usuario = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([
            trim($datos['nombre']), trim($datos['telefono']),
            trim($datos['correo'] ?? '') ?: null, $id
        ]);
    }

    public function desactivar($id) {
        // Un usuario con libros pendientes no se puede desactivar.
        $sql = "UPDATE usuarios SET activo = 0
                WHERE id_usuario = ? AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_usuario = usuarios.id_usuario
                    AND p.fecha_devolucion IS NULL
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function activar($id) {
        $consulta = $this->conexion->prepare(
            "UPDATE usuarios SET activo = 1 WHERE id_usuario = ?"
        );
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function eliminar($id) {
        // Solo se borra si nunca ha tenido prestamos.
        $sql = "DELETE FROM usuarios WHERE id_usuario = ?
                AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_usuario = usuarios.id_usuario
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }
}
