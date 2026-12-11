<?php
class Libro {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($busqueda = '', $genero = '', $idioma = '', $disponibilidad = '') {
        $sql = "SELECT * FROM libros WHERE 1=1";
        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (titulo LIKE ? OR autor LIKE ? OR editorial LIKE ?)";
            $like = '%' . $busqueda . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($genero !== '') {
            $sql .= " AND genero = ?";
            $params[] = $genero;
        }

        if ($idioma !== '') {
            $sql .= " AND idioma = ?";
            $params[] = $idioma;
        }

        if ($disponibilidad === 'disponibles') {
            $sql .= " AND EXISTS (
                SELECT 1 FROM ejemplares e
                WHERE e.id_libro = libros.id_libro
                AND e.habilitado = 1
                AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = e.id_ejemplar
                    AND p.fecha_devolucion IS NULL
                )
            )";
        } elseif ($disponibilidad === 'no_disponibles') {
            $sql .= " AND NOT EXISTS (
                SELECT 1 FROM ejemplares e
                WHERE e.id_libro = libros.id_libro
                AND e.habilitado = 1
                AND NOT EXISTS (
                    SELECT 1 FROM prestamos p
                    WHERE p.id_ejemplar = e.id_ejemplar
                    AND p.fecha_devolucion IS NULL
                )
            )";
        }

        $sql .= " ORDER BY titulo";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($params);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerGeneros() {
        return $this->conexion->query("SELECT DISTINCT genero FROM libros ORDER BY genero")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function obtenerIdiomas() {
        return $this->conexion->query("SELECT DISTINCT idioma FROM libros ORDER BY idioma")->fetchAll(PDO::FETCH_COLUMN);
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

    // Guardar el título y todas sus copias en una sola operación.
    public function guardarConEjemplares($datos, $cantidad) {
        if ($cantidad < 1 || $cantidad > 100) {
            throw new Exception('La cantidad debe estar entre 1 y 100.');
        }
        $this->conexion->beginTransaction();
        try {
            $id = $this->guardar($datos);
            $consulta = $this->conexion->prepare("INSERT INTO ejemplares (id_libro) VALUES (?)");
            for ($i = 0; $i < $cantidad; $i++) {
                $consulta->execute([$id]);
            }
            $this->conexion->commit();
            return $id;
        } catch (Exception $error) {
            $this->conexion->rollBack();
            throw $error;
        }
    }

    public function editar($id, $datos) {
        if (!$this->buscar($id)) {
            throw new Exception('El registro no existe.');
        }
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
