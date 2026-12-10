<?php
require_once 'config/database.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$conexion->prepare("UPDATE personal SET contrasena_hash = ? WHERE id_personal = 1")->execute([$hash]);
$hash2 = password_hash('biblio123', PASSWORD_DEFAULT);
$conexion->prepare("UPDATE personal SET contrasena_hash = ? WHERE id_personal > 1")->execute([$hash2]);
echo "Contraseñas reseteadas.<br>";
echo "Admin: admin@bibliolocal.test / admin123<br>";
echo "Bibliotecarios: bibliotecario1@bibliolocal.test ... bibliotecario5@bibliolocal.test / biblio123";