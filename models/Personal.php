<?php
class Personal {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($filtros = []) {
        $sql = "SELECT id_personal, nombre, telefono, correo, rol, estado, cambiar_contrasena, creado_en
                FROM personal";
        $condiciones = [];
        $parametros = [];

        $busqueda = trim((string) ($filtros['busqueda'] ?? ''));
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $condiciones[] = "(nombre LIKE ? OR correo LIKE ? OR telefono LIKE ?)";
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        $estado = trim((string) ($filtros['estado'] ?? ''));
        if (in_array($estado, ['activo', 'suspendido', 'eliminado'], true)) {
            $condiciones[] = "estado = ?";
            $parametros[] = $estado;
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " ORDER BY (rol = 'administrador') DESC, nombre ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $sql = "SELECT id_personal, nombre, telefono, correo, rol, estado, cambiar_contrasena, creado_en
                FROM personal WHERE id_personal = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function autenticar($correo, $contrasena) {
        $correo = trim((string) $correo);
        $contrasena = (string) $contrasena;

        if ($correo === '' || $contrasena === '') {
            throw new Exception('Ingresa tu correo electrónico y contraseña.');
        }

        $consulta = $this->conexion->prepare(
            "SELECT id_personal, nombre, telefono, correo, contrasena_hash, rol, estado, cambiar_contrasena
             FROM personal
             WHERE LOWER(correo) = LOWER(?)"
        );
        $consulta->execute([$correo]);
        $cuenta = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$cuenta || !password_verify($contrasena, $cuenta['contrasena_hash'])) {
            throw new Exception('Correo electrónico o contraseña incorrectos.');
        }

        if ($cuenta['estado'] === 'suspendido') {
            throw new Exception('Tu cuenta está suspendida. Contacta al administrador.');
        }

        if ($cuenta['estado'] !== 'activo') {
            throw new Exception('Tu cuenta ya no tiene acceso al sistema.');
        }

        unset($cuenta['contrasena_hash']);
        return $cuenta;
    }

    public function guardar($datos) {
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        $telefono = trim((string) ($datos['telefono'] ?? ''));
        $correo = trim((string) ($datos['correo'] ?? ''));
        $contrasena = (string) ($datos['contrasena'] ?? '');

        if ($nombre === '' || $telefono === '' || $correo === '') {
            throw new Exception('Nombre, teléfono y correo son obligatorios.');
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El formato del correo electrónico no es válido.');
        }
        if (mb_strlen($contrasena) < 8) {
            throw new Exception('La contraseña inicial debe tener al menos 8 caracteres.');
        }

        $this->verificarCorreoDisponible($correo);

        // El administrador solo crea cuentas de bibliotecarios.
        $sql = "INSERT INTO personal
                (nombre, telefono, correo, contrasena_hash, rol, cambiar_contrasena)
                VALUES (?, ?, ?, ?, 'bibliotecario', 1)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            $nombre,
            $telefono,
            $correo,
            password_hash($contrasena, PASSWORD_DEFAULT),
        ]);
        return $this->conexion->lastInsertId();
    }

    public function editarDatos($id, $nombre, $telefono) {
        $id = (int) $id;
        $nombre = trim((string) $nombre);
        $telefono = trim((string) $telefono);

        if ($nombre === '' || $telefono === '') {
            throw new Exception('Nombre y teléfono son obligatorios.');
        }

        $actual = $this->buscar($id);
        if (!$actual) {
            throw new Exception('No se encontró la cuenta indicada.');
        }
        if ($actual['estado'] === 'eliminado') {
            throw new Exception('No se puede editar una cuenta marcada como eliminada.');
        }

        // El correo y la contraseña se cambian únicamente desde Mi Perfil.
        $sql = "UPDATE personal SET nombre = ?, telefono = ? WHERE id_personal = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([$nombre, $telefono, $id]);
    }

    public function suspender($id) {
        $sql = "UPDATE personal SET estado = 'suspendido'
                WHERE id_personal = ? AND rol = 'bibliotecario' AND estado = 'activo'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function activar($id) {
        $sql = "UPDATE personal SET estado = 'activo'
                WHERE id_personal = ? AND rol = 'bibliotecario' AND estado = 'suspendido'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function eliminar($id) {
        // Conservamos el registro para no perder el historial de préstamos.
        $sql = "UPDATE personal SET estado = 'eliminado'
                WHERE id_personal = ? AND rol = 'bibliotecario' AND estado <> 'eliminado'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    public function cambiarCorreo($id, $correo) {
        $id = (int) $id;
        $correo = trim((string) $correo);

        if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Ingresa un correo electrónico válido.');
        }

        $this->verificarCorreoDisponible($correo, $id);

        $sql = "UPDATE personal SET correo = ? WHERE id_personal = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([$correo, $id]);
    }

    public function cambiarContrasena($id, $actual, $nueva) {
        $id = (int) $id;
        $actual = (string) $actual;
        $nueva = (string) $nueva;

        if ($actual === '' || $nueva === '') {
            throw new Exception('Debes completar la contraseña actual y la nueva contraseña.');
        }
        if (mb_strlen($nueva) < 8) {
            throw new Exception('La nueva contraseña debe tener al menos 8 caracteres.');
        }

        $consulta = $this->conexion->prepare(
            "SELECT contrasena_hash FROM personal WHERE id_personal = ?"
        );
        $consulta->execute([$id]);
        $datos = $consulta->fetch(PDO::FETCH_ASSOC);
        if (!$datos || !password_verify($actual, $datos['contrasena_hash'])) {
            return false;
        }

        $sql = "UPDATE personal SET contrasena_hash = ?, cambiar_contrasena = 0
                WHERE id_personal = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([password_hash($nueva, PASSWORD_DEFAULT), $id]);
    }

    private function verificarCorreoDisponible(string $correo, ?int $excluirId = null): void {
        if ($excluirId !== null) {
            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM personal WHERE LOWER(correo) = LOWER(?) AND id_personal <> ?"
            );
            $consulta->execute([$correo, $excluirId]);
        } else {
            $consulta = $this->conexion->prepare(
                "SELECT COUNT(*) FROM personal WHERE LOWER(correo) = LOWER(?)"
            );
            $consulta->execute([$correo]);
        }

        if ((int) $consulta->fetchColumn() > 0) {
            throw new Exception('Ya existe una cuenta registrada con ese correo electrónico.');
        }
    }
}
