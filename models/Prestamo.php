<?php
class Prestamo {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($filtros = []) {
        $sql = "SELECT p.*, u.nombre AS usuario, u.telefono AS usuario_telefono,
                       l.titulo, l.autor,
                       per.nombre AS registrado_por_nombre,
                       CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                       CASE
                           WHEN p.fecha_devolucion IS NOT NULL THEN 'Devuelto'
                           WHEN p.fecha_limite < CURDATE() THEN 'Vencido'
                           ELSE 'Pendiente'
                       END AS estado,
                       CASE
                           WHEN p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE()
                           THEN DATEDIFF(CURDATE(), p.fecha_limite)
                           ELSE 0
                       END AS dias_atraso
                FROM prestamos p
                JOIN usuarios u ON u.id_usuario = p.id_usuario
                JOIN ejemplares e ON e.id_ejemplar = p.id_ejemplar
                JOIN libros l ON l.id_libro = e.id_libro
                JOIN personal per ON per.id_personal = p.registrado_por";

        $condiciones = [];
        $parametros = [];

        $busqueda = trim((string) ($filtros['busqueda'] ?? ''));
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $condiciones[] = "(u.nombre LIKE ? OR l.titulo LIKE ? OR CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) LIKE ? OR per.nombre LIKE ?)";
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        $estado = trim((string) ($filtros['estado'] ?? ''));
        if ($estado === 'Activos') {
            $condiciones[] = "p.fecha_devolucion IS NULL";
        } elseif ($estado === 'Pendiente') {
            $condiciones[] = "p.fecha_devolucion IS NULL AND p.fecha_limite >= CURDATE()";
        } elseif ($estado === 'Vencido') {
            $condiciones[] = "p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE()";
        } elseif ($estado === 'Devuelto') {
            $condiciones[] = "p.fecha_devolucion IS NOT NULL";
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " ORDER BY (p.fecha_devolucion IS NOT NULL) ASC,
                           (p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE()) DESC,
                           p.fecha_limite ASC,
                           p.id_prestamo DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerResumen() {
        $sql = "SELECT
                    COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN fecha_devolucion IS NULL THEN 1 ELSE 0 END), 0) AS activos,
                    COALESCE(SUM(CASE WHEN fecha_devolucion IS NULL AND fecha_limite >= CURDATE() THEN 1 ELSE 0 END), 0) AS al_dia,
                    COALESCE(SUM(CASE WHEN fecha_devolucion IS NULL AND fecha_limite < CURDATE() THEN 1 ELSE 0 END), 0) AS vencidos,
                    COALESCE(SUM(CASE WHEN fecha_devolucion IS NOT NULL THEN 1 ELSE 0 END), 0) AS devueltos
                FROM prestamos";
        $resumen = $this->conexion->query($sql)->fetch(PDO::FETCH_ASSOC);

        $sqlDisp = "SELECT COUNT(*)
                    FROM ejemplares e
                    LEFT JOIN prestamos p ON p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL
                    WHERE e.habilitado = 1 AND p.id_prestamo IS NULL";
        $resumen['ejemplares_disponibles'] = (int) $this->conexion->query($sqlDisp)->fetchColumn();

        return $resumen;
    }

    public function buscar($id) {
        $consulta = $this->conexion->prepare(
            "SELECT * FROM prestamos WHERE id_prestamo = ?"
        );
        $consulta->execute([(int) $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function listarPorUsuario($idUsuario) {
        $sql = "SELECT p.*, l.titulo, l.autor,
                       per.nombre AS registrado_por_nombre,
                       CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                       CASE
                           WHEN p.fecha_devolucion IS NOT NULL THEN 'Devuelto'
                           WHEN p.fecha_limite < CURDATE() THEN 'Vencido'
                           ELSE 'Pendiente'
                       END AS estado,
                       CASE
                           WHEN p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE()
                           THEN DATEDIFF(CURDATE(), p.fecha_limite)
                           ELSE 0
                       END AS dias_atraso
                FROM prestamos p
                JOIN ejemplares e ON e.id_ejemplar = p.id_ejemplar
                JOIN libros l ON l.id_libro = e.id_libro
                JOIN personal per ON per.id_personal = p.registrado_por
                WHERE p.id_usuario = ?
                ORDER BY (p.fecha_devolucion IS NOT NULL) ASC, p.fecha_limite ASC, p.id_prestamo DESC";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $idUsuario]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignar($idUsuario, $idEjemplar, $idPersonal) {
        $idUsuario = (int) $idUsuario;
        $idEjemplar = (int) $idEjemplar;
        $idPersonal = (int) $idPersonal;

        if ($idUsuario <= 0 || $idEjemplar <= 0) {
            throw new Exception('Selecciona un usuario y un ejemplar válidos.');
        }

        $this->conexion->beginTransaction();
        try {
            $consulta = $this->conexion->prepare(
                "SELECT activo FROM usuarios WHERE id_usuario = ? FOR UPDATE"
            );
            $consulta->execute([$idUsuario]);
            $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
            if (!$usuario || !$usuario['activo']) {
                throw new Exception('El usuario seleccionado no existe o está inactivo.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT habilitado FROM ejemplares WHERE id_ejemplar = ? FOR UPDATE"
            );
            $consulta->execute([$idEjemplar]);
            $ejemplar = $consulta->fetch(PDO::FETCH_ASSOC);
            if (!$ejemplar || !$ejemplar['habilitado']) {
                throw new Exception('El ejemplar seleccionado no existe o está deshabilitado.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM prestamos
                 WHERE id_usuario = ? AND fecha_devolucion IS NULL"
            );
            $consulta->execute([$idUsuario]);
            if ((int) $consulta->fetchColumn() >= 3) {
                throw new Exception('El usuario ya alcanzó el límite de 3 préstamos pendientes.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM prestamos
                 WHERE id_ejemplar = ? AND fecha_devolucion IS NULL"
            );
            $consulta->execute([$idEjemplar]);
            if ((int) $consulta->fetchColumn() > 0) {
                throw new Exception('Este ejemplar ya tiene un préstamo activo.');
            }

            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM personal
                 WHERE id_personal = ? AND estado = 'activo'"
            );
            $consulta->execute([$idPersonal]);
            if (!(int) $consulta->fetchColumn()) {
                throw new Exception('La cuenta del personal que registra no está activa.');
            }

            $sql = "INSERT INTO prestamos
                    (id_usuario, id_ejemplar, registrado_por, fecha_asignacion, fecha_limite)
                    VALUES (?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$idUsuario, $idEjemplar, $idPersonal]);
            $id = (int) $this->conexion->lastInsertId();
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
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }
}
