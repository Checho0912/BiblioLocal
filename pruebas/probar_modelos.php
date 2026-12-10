<?php
// Esta prueba se ejecuta desde una terminal, no desde el navegador.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Prueba disponible solo por terminal.');
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Ejemplar.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Personal.php';
require_once __DIR__ . '/../models/Prestamo.php';

$libros = new Libro($conexion);
$ejemplares = new Ejemplar($conexion);
$usuarios = new Usuario($conexion);
$personal = new Personal($conexion);
$prestamos = new Prestamo($conexion);

try {
    echo 'Libros: ' . count($libros->listar()) . PHP_EOL;
    echo 'Ejemplares: ' . count($ejemplares->listar()) . PHP_EOL;
    echo 'Usuarios: ' . count($usuarios->listar()) . PHP_EOL;
    echo 'Personal: ' . count($personal->listar()) . PHP_EOL;
    echo 'Prestamos: ' . count($prestamos->listar()) . PHP_EOL;
} catch (Exception $error) {
    echo 'Error al consultar la base de datos.' . PHP_EOL;
}
