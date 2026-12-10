<?php
// Copiar este archivo como config/database.php y ajustar las credenciales de XAMPP/MySQL.

$servidor = "localhost";
$baseDatos = "bibliolocal_db";
$usuario = "root";
$contrasena = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
} catch (PDOException $error) {
    die("No se pudo conectar a la base de datos.");
}
