<?php
// Esta herramienta solo se usa desde la terminal en la base de prueba.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Solo disponible desde la terminal.');
}
require_once 'config/database.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$conexion->prepare("UPDATE personal SET contrasena_hash = ? WHERE correo = 'admin@bibliolocal.test'")->execute([$hash]);
$hash2 = password_hash('biblio123', PASSWORD_DEFAULT);
$conexion->prepare("UPDATE personal SET contrasena_hash = ? WHERE correo IN ('bibliotecario1@bibliolocal.test','bibliotecario2@bibliolocal.test','bibliotecario3@bibliolocal.test','bibliotecario4@bibliolocal.test','bibliotecario5@bibliolocal.test')")->execute([$hash2]);
echo "Contraseñas de demostración restablecidas." . PHP_EOL;
