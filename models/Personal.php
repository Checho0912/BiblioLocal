<?php
class Personal {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar() {
        $sql = "SELECT id_personal, nombre, telefono, correo, rol, estado
                FROM personal ORDER BY nombre";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $sql = "SELECT id_personal, nombre, telefono, correo, rol, estado, cambiar_contrasena
                FROM personal WHERE id_personal = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos) {
        $correo = trim($datos['correo']);
        $check = $this->conexion->prepare("SELECT COUNT(*) FROM personal WHERE correo = ?");
        $check->execute([$correo]);
        if ($check->fetchColumn() > 0) {
            throw new Exception('Ya existe una cuenta registrada con ese correo electrónico.');
        }

        // El administrador solo crea cuentas de bibliotecarios.
        $sql = "INSERT INTO personal
                (nombre, telefono, correo, contrasena_hash, rol, cambiar_contrasena)
                VALUES (?, ?, ?, ?, 'bibliotecario', 1)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            trim($datos['nombre']), trim($datos['telefono']),
            $correo, password_hash($datos['contrasena'], PASSWORD_DEFAULT)
        ]);
        return $this->conexion->lastInsertId();
    }

    public function editarDatos($id, $nombre, $telefono) {
        // El correo y la contrasena se cambian desde Mi Perfil.
        $sql = "UPDATE personal SET nombre = ?, telefono = ? WHERE id_personal = ? AND rol = 'bibliotecario' AND estado <> 'eliminado'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([trim($nombre), trim($telefono), $id]);
        return $consulta->rowCount() > 0;
    }

    public function suspender($id) {
        $sql = "UPDATE personal SET estado = 'suspendido'
                WHERE id_personal = ? AND rol = 'bibliotecario' AND estado = 'activo'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function activar($id) {
        $sql = "UPDATE personal SET estado = 'activo'
                WHERE id_personal = ? AND rol = 'bibliotecario' AND estado = 'suspendido'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function eliminar($id) {
        // Conservamos el personal para no perder el historial.
        $sql = "UPDATE personal SET estado = 'eliminado'
                WHERE id_personal = ? AND rol = 'bibliotecario' AND estado <> 'eliminado'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->rowCount() > 0;
    }

    public function cambiarCorreo($id, $correo) {
        $correo = trim($correo);
        $check = $this->conexion->prepare("SELECT COUNT(*) FROM personal WHERE correo = ? AND id_personal <> ?");
        $check->execute([$correo, $id]);
        if ($check->fetchColumn() > 0) {
            throw new Exception('Ese correo electrónico ya está en uso por otra cuenta.');
        }

        $sql = "UPDATE personal SET correo = ? WHERE id_personal = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([$correo, $id]);
    }

    public function cambiarContrasena($id, $actual, $nueva) {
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
}
