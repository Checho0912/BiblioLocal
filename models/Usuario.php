<?php
class Usuario {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($filtros = []) {
        $sql = "SELECT u.id_usuario, u.nombre, u.telefono, u.correo, u.activo,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_devolucion IS NULL THEN 1 ELSE 0 END), 0) AS prestamos_activos,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE() THEN 1 ELSE 0 END), 0) AS prestamos_vencidos,
                       COUNT(p.id_prestamo) AS total_historico
                FROM usuarios u
                LEFT JOIN prestamos p ON p.id_usuario = u.id_usuario";

        $condiciones = [];
        $parametros = [];

        $busqueda = trim((string) ($filtros['busqueda'] ?? ''));
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $condiciones[] = "(u.nombre LIKE ? OR u.telefono LIKE ? OR COALESCE(u.correo, '') LIKE ?)";
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        $estado = trim((string) ($filtros['estado'] ?? ''));
        if ($estado === 'activos') {
            $condiciones[] = "u.activo = 1";
        } elseif ($estado === 'inactivos') {
            $condiciones[] = "u.activo = 0";
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " GROUP BY u.id_usuario, u.nombre, u.telefono, u.correo, u.activo";

        if ($estado === 'vencidos') {
            $sql .= " HAVING prestamos_vencidos > 0";
        }

        $sql .= " ORDER BY prestamos_vencidos DESC, u.nombre ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarDisponiblesParaPrestamo() {
        $sql = "SELECT u.id_usuario, u.nombre, u.telefono,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_devolucion IS NULL THEN 1 ELSE 0 END), 0) AS prestamos_activos,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE() THEN 1 ELSE 0 END), 0) AS prestamos_vencidos
                FROM usuarios u
                LEFT JOIN prestamos p ON p.id_usuario = u.id_usuario
                WHERE u.activo = 1
                GROUP BY u.id_usuario, u.nombre, u.telefono
                HAVING prestamos_activos < 3
                ORDER BY u.nombre ASC";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $sql = "SELECT u.id_usuario, u.nombre, u.telefono, u.correo, u.activo,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_devolucion IS NULL THEN 1 ELSE 0 END), 0) AS prestamos_activos,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_devolucion IS NULL AND p.fecha_limite < CURDATE() THEN 1 ELSE 0 END), 0) AS prestamos_vencidos,
                       COUNT(p.id_prestamo) AS total_historico
                FROM usuarios u
                LEFT JOIN prestamos p ON p.id_usuario = u.id_usuario
                WHERE u.id_usuario = ?
                GROUP BY u.id_usuario, u.nombre, u.telefono, u.correo, u.activo";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos) {
        $limpios = $this->validarDatos($datos);

        $sql = "INSERT INTO usuarios (nombre, telefono, correo) VALUES (?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            $limpios['nombre'],
            $limpios['telefono'],
            $limpios['correo'],
        ]);
        return $this->conexion->lastInsertId();
    }

    public function editar($id, $datos) {
        $id = (int) $id;
        $limpios = $this->validarDatos($datos);

        if (!$this->buscar($id)) {
            throw new Exception('No se encontró el usuario seleccionado.');
        }

        $sql = "UPDATE usuarios SET nombre = ?, telefono = ?, correo = ?
                WHERE id_usuario = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([
            $limpios['nombre'],
            $limpios['telefono'],
            $limpios['correo'],
            $id,
        ]);
    }

    public function desactivar($id) {
        // Un usuario con libros pendientes no se puede desactivar.
        $sql = "UPDATE usuarios SET activo = 0
                WHERE id_usuario = ? AND activo = 1 AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_usuario = usuarios.id_usuario
                    AND p.fecha_devolucion IS NULL
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function activar($id) {
        $consulta = $this->conexion->prepare(
            "UPDATE usuarios SET activo = 1 WHERE id_usuario = ? AND activo = 0"
        );
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function eliminar($id) {
        // Solo se borra si nunca ha tenido préstamos.
        $sql = "DELETE FROM usuarios WHERE id_usuario = ?
                AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_usuario = usuarios.id_usuario
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    private function validarDatos(array $datos): array {
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        $telefono = trim((string) ($datos['telefono'] ?? ''));
        $correo = trim((string) ($datos['correo'] ?? ''));

        if ($nombre === '' || $telefono === '') {
            throw new Exception('Nombre y teléfono son obligatorios.');
        }

        if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El formato del correo electrónico no es válido.');
        }

        return [
            'nombre' => $nombre,
            'telefono' => $telefono,
            'correo' => $correo !== '' ? $correo : null,
        ];
    }
}
