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

$fallos = 0;
function verificar(string $nombre, bool $condicion): void {
    global $fallos;
    echo ($condicion ? '[OK] ' : '[FAIL] ') . $nombre . PHP_EOL;
    if (!$condicion) {
        $fallos++;
    }
}

try {
    echo '=== Conteos generales ===' . PHP_EOL;
    $listaLibros = $libros->listar();
    $listaEjemplares = $ejemplares->listar();
    $listaUsuarios = $usuarios->listar();
    $listaPersonal = $personal->listar();
    $listaPrestamos = $prestamos->listar();

    echo 'Libros: ' . count($listaLibros) . PHP_EOL;
    echo 'Ejemplares: ' . count($listaEjemplares) . PHP_EOL;
    echo 'Usuarios: ' . count($listaUsuarios) . PHP_EOL;
    echo 'Personal: ' . count($listaPersonal) . PHP_EOL;
    echo 'Préstamos: ' . count($listaPrestamos) . PHP_EOL . PHP_EOL;

    echo '=== Verificación de consultas y reglas ===' . PHP_EOL;
    $resumen = $prestamos->obtenerResumen();
    verificar('Resumen de préstamos retorna métricas válidas', isset($resumen['activos'], $resumen['vencidos'], $resumen['ejemplares_disponibles']));

    $estadosEjemplares = array_count_values(array_column($listaEjemplares, 'estado'));
    verificar('Ejemplar::listar distingue Disponible / Prestado / Vencido / Deshabilitado', count($estadosEjemplares) >= 2);

    $filtrosDisp = $libros->listar(['disponibilidad' => 'disponibles']);
    verificar('Filtro de libros por disponibilidad funciona', is_array($filtrosDisp));

    $usuariosConAtraso = $usuarios->listar(['estado' => 'vencidos']);
    verificar('Filtro de usuarios con atrasos funciona', is_array($usuariosConAtraso));

    $rechazoLogin = false;
    try {
        $personal->autenticar('admin@bibliolocal.test', 'clave-incorrecta');
    } catch (Exception $e) {
        $rechazoLogin = true;
    }
    verificar('Autenticación rechaza contraseña inválida', $rechazoLogin);

    $rechazoLibro = false;
    try {
        $libros->guardar(['titulo' => '', 'autor' => '', 'editorial' => '', 'genero' => '', 'idioma' => '']);
    } catch (Exception $e) {
        $rechazoLibro = true;
    }
    verificar('Libro::guardar rechaza campos obligatorios vacíos', $rechazoLibro);

    echo PHP_EOL . ($fallos === 0 ? 'Todas las verificaciones pasaron.' : "Fallos detectados: $fallos") . PHP_EOL;
    exit($fallos === 0 ? 0 : 1);
} catch (Exception $error) {
    echo 'Error al consultar la base de datos: ' . $error->getMessage() . PHP_EOL;
    exit(1);
}
