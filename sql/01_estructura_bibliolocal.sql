CREATE DATABASE IF NOT EXISTS bibliolocal_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bibliolocal_db;
SET NAMES utf8mb4;

-- Personal que utiliza el sistema (no confundir con lectores).
CREATE TABLE IF NOT EXISTS personal (
    id_personal INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'bibliotecario') NOT NULL DEFAULT 'bibliotecario',
    estado ENUM('activo', 'suspendido', 'eliminado') NOT NULL DEFAULT 'activo',
    cambiar_contrasena TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_personal),
    UNIQUE KEY uq_personal_correo (correo)
) ENGINE=InnoDB;

-- Personas que piden libros presencialmente: no tienen sesión.
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(150) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_usuario)
) ENGINE=InnoDB;

-- Ficha bibliográfica: un registro por título/edición catalogada.
CREATE TABLE IF NOT EXISTS libros (
    id_libro INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    editorial VARCHAR(150) NOT NULL,
    genero VARCHAR(100) NOT NULL,
    idioma VARCHAR(50) NOT NULL,
    anio_publicacion SMALLINT UNSIGNED NULL,
    descripcion TEXT NULL,
    PRIMARY KEY (id_libro)
) ENGINE=InnoDB;

-- Ejemplar físico. Código visible calculado como LIB- + ID con 6 dígitos.
-- p.ej. id_ejemplar=7 -> LIB-000007.
CREATE TABLE IF NOT EXISTS ejemplares (
    id_ejemplar INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_libro INT UNSIGNED NOT NULL,
    habilitado TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_ejemplar),
    KEY idx_ejemplares_libro (id_libro),
    CONSTRAINT fk_ejemplares_libros
        FOREIGN KEY (id_libro) REFERENCES libros(id_libro)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Historial de asignaciones. NULL en fecha_devolucion = pendiente.
-- Un préstamo vencido es pendiente Y fecha_limite < CURDATE().
CREATE TABLE IF NOT EXISTS prestamos (
    id_prestamo INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario INT UNSIGNED NOT NULL,
    id_ejemplar INT UNSIGNED NOT NULL,
    registrado_por INT UNSIGNED NOT NULL,
    fecha_asignacion DATE NOT NULL,
    fecha_limite DATE NOT NULL,
    fecha_devolucion DATE NULL DEFAULT NULL,
    PRIMARY KEY (id_prestamo),
    KEY idx_prestamos_usuario_abiertos (id_usuario, fecha_devolucion),
    KEY idx_prestamos_ejemplar_abiertos (id_ejemplar, fecha_devolucion),
    KEY idx_prestamos_vencimiento (fecha_devolucion, fecha_limite),
    KEY idx_prestamos_personal (registrado_por),
    CONSTRAINT fk_prestamos_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prestamos_ejemplares
        FOREIGN KEY (id_ejemplar) REFERENCES ejemplares(id_ejemplar)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prestamos_personal
        FOREIGN KEY (registrado_por) REFERENCES personal(id_personal)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_prestamos_fechas
        CHECK (fecha_limite >= fecha_asignacion
           AND (fecha_devolucion IS NULL OR fecha_devolucion >= fecha_asignacion))
) ENGINE=InnoDB;
