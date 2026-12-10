<?php
class Ejemplar {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($filtros = []) {
        $sql = "SELECT e.id_ejemplar, e.id_libro, e.habilitado,
                       l.titulo, l.autor,
                       CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo,
                       p.id_prestamo AS id_prestamo_activo,
                       p.id_usuario AS id_usuario_prestamo,
                       u.nombre AS usuario_prestamo,
                       p.fecha_asignacion,
                       p.fecha_limite,
                       CASE WHEN p.id_prestamo IS NOT NULL THEN 1 ELSE 0 END AS prestado,
                       CASE
                           WHEN e.habilitado = 0 THEN 'Deshabilitado'
                           WHEN p.id_prestamo IS NOT NULL AND p.fecha_limite < CURDATE() THEN 'Vencido'
                           WHEN p.id_prestamo IS NOT NULL THEN 'Prestado'
                           ELSE 'Disponible'
                       END AS estado
                FROM ejemplares e
                JOIN libros l ON l.id_libro = e.id_libro
                LEFT JOIN prestamos p ON p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL
                LEFT JOIN usuarios u ON u.id_usuario = p.id_usuario";

        $condiciones = [];
        $parametros = [];

        if (!empty($filtros['id_libro'])) {
            $condiciones[] = "e.id_libro = ?";
            $parametros[] = (int) $filtros['id_libro'];
        }

        $busqueda = trim((string) ($filtros['busqueda'] ?? ''));
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $condiciones[] = "(CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) LIKE ? OR l.titulo LIKE ? OR l.autor LIKE ? OR COALESCE(u.nombre, '') LIKE ?)";
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        $estado = trim((string) ($filtros['estado'] ?? ''));
        if ($estado === 'Disponible') {
            $condiciones[] = "e.habilitado = 1 AND p.id_prestamo IS NULL";
        } elseif ($estado === 'Prestado') {
            $condiciones[] = "e.habilitado = 1 AND p.id_prestamo IS NOT NULL AND p.fecha_limite >= CURDATE()";
        } elseif ($estado === 'Vencido') {
            $condiciones[] = "e.habilitado = 1 AND p.id_prestamo IS NOT NULL AND p.fecha_limite < CURDATE()";
        } elseif ($estado === 'Deshabilitado') {
            $condiciones[] = "e.habilitado = 0";
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " ORDER BY l.titulo ASC, e.id_ejemplar ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorLibro($idLibro) {
        return $this->listar(['id_libro' => (int) $idLibro]);
    }

    public function listarAgrupadosPorLibro() {
        $todos = $this->listar();
        $agrupados = [];
        foreach ($todos as $ejemplar) {
            $agrupados[(int) $ejemplar['id_libro']][] = $ejemplar;
        }
        return $agrupados;
    }

    public function listarDisponibles() {
        return $this->listar(['estado' => 'Disponible']);
    }

    public function buscar($id) {
        $sql = "SELECT e.*, CONCAT('LIB-', LPAD(e.id_ejemplar, 6, '0')) AS codigo
                FROM ejemplares e WHERE e.id_ejemplar = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function agregar($idLibro, $cantidad) {
        $idLibro = (int) $idLibro;
        $cantidad = (int) $cantidad;

        if ($idLibro <= 0) {
            throw new Exception('Selecciona un libro válido.');
        }
        if ($cantidad < 1 || $cantidad > 100) {
            throw new Exception('La cantidad debe estar entre 1 y 100.');
        }

        $verificaLibro = $this->conexion->prepare(
            "SELECT COUNT(*) FROM libros WHERE id_libro = ?"
        );
        $verificaLibro->execute([$idLibro]);
        if ((int) $verificaLibro->fetchColumn() === 0) {
            throw new Exception('El libro seleccionado no existe.');
        }

        $ids = [];
        $this->conexion->beginTransaction();
        try {
            $consulta = $this->conexion->prepare(
                "INSERT INTO ejemplares (id_libro) VALUES (?)"
            );
            for ($i = 0; $i < $cantidad; $i++) {
                $consulta->execute([$idLibro]);
                $ids[] = (int) $this->conexion->lastInsertId();
            }
            $this->conexion->commit();
            return $ids;
        } catch (Exception $error) {
            $this->conexion->rollBack();
            throw $error;
        }
    }

    public function deshabilitar($id) {
        // No se deshabilita un ejemplar mientras esté prestado.
        $sql = "UPDATE ejemplares SET habilitado = 0
                WHERE id_ejemplar = ? AND habilitado = 1 AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = ejemplares.id_ejemplar
                    AND p.fecha_devolucion IS NULL
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function habilitar($id) {
        $consulta = $this->conexion->prepare(
            "UPDATE ejemplares SET habilitado = 1 WHERE id_ejemplar = ? AND habilitado = 0"
        );
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function eliminar($id) {
        // Un ejemplar con historial de préstamos no se borra.
        $sql = "DELETE FROM ejemplares WHERE id_ejemplar = ?
                AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = ejemplares.id_ejemplar
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }
}
