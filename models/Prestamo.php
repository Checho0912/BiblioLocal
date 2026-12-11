<?php
class Prestamo {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($busqueda = '', $estado = '') {
        $sql = "SELECT p.*, u.nombre AS usuario, l.titulo,
                CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                CASE
                    WHEN p.fecha_devolucion IS NOT NULL THEN 'Devuelto'
                    WHEN p.fecha_limite < CURDATE() THEN 'Vencido'
                    ELSE 'Pendiente'
                END AS estado
                FROM prestamos p
                JOIN usuarios u ON u.id_usuario = p.id_usuario
                JOIN ejemplares e ON e.id_ejemplar = p.id_ejemplar
                JOIN libros l ON l.id_libro = e.id_libro
                WHERE 1=1";
        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (u.nombre LIKE ? OR l.titulo LIKE ? OR CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) LIKE ?)";
            $like = '%' . $busqueda . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($estado === 'Pendiente') {
            $sql .= " AND p.fecha_devolucion IS NULL AND p.fecha_limite >= CURDATE()";
        } elseif ($estado === 'Vencido') {
            $sql .= " AND p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE()";
        } elseif ($estado === 'Devuelto') {
            $sql .= " AND p.fecha_devolucion IS NOT NULL";
        }

        $sql .= " ORDER BY p.fecha_asignacion DESC, p.id_prestamo DESC";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($params);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $consulta = $this->conexion->prepare(
            "SELECT * FROM prestamos WHERE id_prestamo = ?"
        );
        $consulta->execute([$id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function listarPorUsuario($idUsuario) {
        $sql = "SELECT p.*, l.titulo,
                CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                CASE
                    WHEN p.fecha_devolucion IS NOT NULL THEN 'Devuelto'
                    WHEN p.fecha_limite < CURDATE() THEN 'Vencido'
                    ELSE 'Pendiente'
                END AS estado
                FROM prestamos p
                JOIN ejemplares e ON e.id_ejemplar = p.id_ejemplar
                JOIN libros l ON l.id_libro = e.id_libro
                WHERE p.id_usuario = ?
                ORDER BY p.fecha_asignacion DESC";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idUsuario]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignar($idUsuario, $idEjemplar, $idPersonal) {
        // Revisamos los prestamos antes de asignar un ejemplar.
        $this->conexion->beginTransaction();
        try {
            $consulta = $this->conexion->prepare(
                "SELECT activo FROM usuarios WHERE id_usuario = ? FOR UPDATE"
            );
            $consulta->execute([$idUsuario]);
            $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
            if (!$usuario || !$usuario['activo']) {
                throw new Exception('El usuario no esta activo.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT habilitado FROM ejemplares WHERE id_ejemplar = ? FOR UPDATE"
            );
            $consulta->execute([$idEjemplar]);
            $ejemplar = $consulta->fetch(PDO::FETCH_ASSOC);
            if (!$ejemplar || !$ejemplar['habilitado']) {
                throw new Exception('El ejemplar no esta habilitado.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM prestamos
                 WHERE id_usuario = ? AND fecha_devolucion IS NULL"
            );
            $consulta->execute([$idUsuario]);
            if ($consulta->fetchColumn() >= 3) {
                throw new Exception('El usuario ya tiene tres libros asignados.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM prestamos
                 WHERE id_ejemplar = ? AND fecha_devolucion IS NULL"
            );
            $consulta->execute([$idEjemplar]);
            if ($consulta->fetchColumn() > 0) {
                throw new Exception('Este ejemplar ya esta prestado.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM personal
                 WHERE id_personal = ? AND estado = 'activo'"
            );
            $consulta->execute([$idPersonal]);
            if (!$consulta->fetchColumn()) {
                throw new Exception('El bibliotecario no esta activo.');
            }

            $sql = "INSERT INTO prestamos
                    (id_usuario, id_ejemplar, registrado_por, fecha_asignacion, fecha_limite)
                    VALUES (?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$idUsuario, $idEjemplar, $idPersonal]);
            $id = $this->conexion->lastInsertId();
            $this->conexion->commit();
            return $id;
        } catch (Exception $error) {
            $this->conexion->rollBack();
            throw $error;
        }
    }

    public function devolver($id) {
        $sql = "UPDATE prestamos SET fecha_devolucion = CURDATE()
                WHERE id_prestamo = ? AND fecha_devolucion IS NULL";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }
}
