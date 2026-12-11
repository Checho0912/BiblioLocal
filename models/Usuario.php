<?php
class Usuario {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($busqueda = '', $estado = '') {
        $sql = "SELECT u.*,
                (SELECT COUNT(*) FROM prestamos p
                 WHERE p.id_usuario = u.id_usuario
                 AND p.fecha_devolucion IS NULL) AS prestamos_activos,
                (SELECT COUNT(*) FROM prestamos p
                 WHERE p.id_usuario = u.id_usuario
                 AND p.fecha_devolucion IS NULL
                 AND p.fecha_limite < CURDATE()) AS prestamos_vencidos
                FROM usuarios u
                WHERE 1=1";
        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (u.nombre LIKE ? OR u.telefono LIKE ? OR COALESCE(u.correo, '') LIKE ?)";
            $like = '%' . $busqueda . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($estado === 'activos') {
            $sql .= " AND u.activo = 1";
        } elseif ($estado === 'inactivos') {
            $sql .= " AND u.activo = 0";
        } elseif ($estado === 'vencidos') {
            $sql .= " AND EXISTS (
                SELECT 1 FROM prestamos p
                WHERE p.id_usuario = u.id_usuario
                AND p.fecha_devolucion IS NULL
                AND p.fecha_limite < CURDATE()
            )";
        }

        $sql .= " ORDER BY u.nombre";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($params);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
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
        if (!$this->buscar($id)) {
            throw new Exception('El registro no existe.');
        }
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
