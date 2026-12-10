<?php
class Libro {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($filtros = []) {
        $sql = "SELECT l.id_libro, l.titulo, l.autor, l.editorial, l.genero,
                       l.idioma, l.anio_publicacion, l.descripcion,
                       COUNT(DISTINCT e.id_ejemplar) AS total_ejemplares,
                       COALESCE(SUM(CASE WHEN e.id_ejemplar IS NOT NULL AND e.habilitado = 1 AND p.id_prestamo IS NULL THEN 1 ELSE 0 END), 0) AS ejemplares_disponibles,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL THEN 1 ELSE 0 END), 0) AS ejemplares_prestados,
                       COALESCE(SUM(CASE WHEN p.id_prestamo IS NOT NULL AND p.fecha_limite < CURDATE() THEN 1 ELSE 0 END), 0) AS ejemplares_vencidos,
                       COALESCE(SUM(CASE WHEN e.id_ejemplar IS NOT NULL AND e.habilitado = 0 THEN 1 ELSE 0 END), 0) AS ejemplares_deshabilitados
                FROM libros l
                LEFT JOIN ejemplares e ON e.id_libro = l.id_libro
                LEFT JOIN prestamos p ON p.id_ejemplar = e.id_ejemplar AND p.fecha_devolucion IS NULL";

        $condiciones = [];
        $parametros = [];

        $busqueda = trim((string) ($filtros['busqueda'] ?? ''));
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $condiciones[] = "(l.titulo LIKE ? OR l.autor LIKE ? OR l.editorial LIKE ?)";
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        $genero = trim((string) ($filtros['genero'] ?? ''));
        if ($genero !== '') {
            $condiciones[] = "l.genero = ?";
            $parametros[] = $genero;
        }

        $idioma = trim((string) ($filtros['idioma'] ?? ''));
        if ($idioma !== '') {
            $condiciones[] = "l.idioma = ?";
            $parametros[] = $idioma;
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " GROUP BY l.id_libro, l.titulo, l.autor, l.editorial, l.genero,
                           l.idioma, l.anio_publicacion, l.descripcion";

        $disponibilidad = trim((string) ($filtros['disponibilidad'] ?? ''));
        if ($disponibilidad === 'disponibles') {
            $sql .= " HAVING ejemplares_disponibles > 0";
        } elseif ($disponibilidad === 'no_disponibles') {
            $sql .= " HAVING ejemplares_disponibles = 0";
        }

        $sql .= " ORDER BY l.titulo ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerGeneros() {
        $sql = "SELECT DISTINCT genero FROM libros WHERE genero <> '' ORDER BY genero ASC";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    public function obtenerIdiomas() {
        $sql = "SELECT DISTINCT idioma FROM libros WHERE idioma <> '' ORDER BY idioma ASC";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    public function buscar($id) {
        $sql = "SELECT * FROM libros WHERE id_libro = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos) {
        $limpios = $this->validarDatos($datos);

        $sql = "INSERT INTO libros
                (titulo, autor, editorial, genero, idioma, anio_publicacion, descripcion)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            $limpios['titulo'],
            $limpios['autor'],
            $limpios['editorial'],
            $limpios['genero'],
            $limpios['idioma'],
            $limpios['anio_publicacion'],
            $limpios['descripcion'],
        ]);
        return $this->conexion->lastInsertId();
    }

    public function guardarConEjemplares($datos, $cantidadEjemplares = 0) {
        $limpios = $this->validarDatos($datos);
        $cantidad = (int) $cantidadEjemplares;

        if ($cantidad < 0 || $cantidad > 100) {
            throw new Exception('La cantidad inicial de ejemplares debe estar entre 0 y 100.');
        }

        $this->conexion->beginTransaction();
        try {
            $sql = "INSERT INTO libros
                    (titulo, autor, editorial, genero, idioma, anio_publicacion, descripcion)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                $limpios['titulo'],
                $limpios['autor'],
                $limpios['editorial'],
                $limpios['genero'],
                $limpios['idioma'],
                $limpios['anio_publicacion'],
                $limpios['descripcion'],
            ]);
            $idLibro = (int) $this->conexion->lastInsertId();

            $codigos = [];
            if ($cantidad > 0) {
                $stmtEjemplar = $this->conexion->prepare(
                    "INSERT INTO ejemplares (id_libro) VALUES (?)"
                );
                for ($i = 0; $i < $cantidad; $i++) {
                    $stmtEjemplar->execute([$idLibro]);
                    $idEjemplar = (int) $this->conexion->lastInsertId();
                    $codigos[] = sprintf('LIB-%06d', $idEjemplar);
                }
            }

            $this->conexion->commit();
            return [
                'id_libro' => $idLibro,
                'codigos' => $codigos,
            ];
        } catch (Exception $error) {
            $this->conexion->rollBack();
            throw $error;
        }
    }

    public function editar($id, $datos) {
        $id = (int) $id;
        $limpios = $this->validarDatos($datos);

        if (!$this->buscar($id)) {
            throw new Exception('No se encontró el libro seleccionado.');
        }

        $sql = "UPDATE libros SET titulo = ?, autor = ?, editorial = ?,
                genero = ?, idioma = ?, anio_publicacion = ?, descripcion = ?
                WHERE id_libro = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([
            $limpios['titulo'],
            $limpios['autor'],
            $limpios['editorial'],
            $limpios['genero'],
            $limpios['idioma'],
            $limpios['anio_publicacion'],
            $limpios['descripcion'],
            $id,
        ]);
    }

    public function eliminar($id) {
        // Solo se borra un título si todavía no tiene ejemplares.
        $sql = "DELETE FROM libros WHERE id_libro = ?
                AND NOT EXISTS (
                    SELECT 1 FROM ejemplares WHERE ejemplares.id_libro = libros.id_libro
                )";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([(int) $id]);
        return $consulta->rowCount() > 0;
    }

    private function validarDatos(array $datos): array {
        $titulo = trim((string) ($datos['titulo'] ?? ''));
        $autor = trim((string) ($datos['autor'] ?? ''));
        $editorial = trim((string) ($datos['editorial'] ?? ''));
        $genero = trim((string) ($datos['genero'] ?? ''));
        $idioma = trim((string) ($datos['idioma'] ?? ''));
        $anioRaw = trim((string) ($datos['anio_publicacion'] ?? ''));
        $descripcion = trim((string) ($datos['descripcion'] ?? ''));

        if ($titulo === '' || $autor === '' || $editorial === '' || $genero === '' || $idioma === '') {
            throw new Exception('Título, autor, editorial, género e idioma son obligatorios.');
        }

        $anio = null;
        if ($anioRaw !== '') {
            $anioMax = (int) date('Y') + 1;
            if (!ctype_digit($anioRaw) || (int) $anioRaw < 1000 || (int) $anioRaw > $anioMax) {
                throw new Exception("El año de publicación debe estar entre 1000 y $anioMax.");
            }
            $anio = (int) $anioRaw;
        }

        return [
            'titulo' => $titulo,
            'autor' => $autor,
            'editorial' => $editorial,
            'genero' => $genero,
            'idioma' => $idioma,
            'anio_publicacion' => $anio,
            'descripcion' => $descripcion !== '' ? $descripcion : null,
        ];
    }
}
