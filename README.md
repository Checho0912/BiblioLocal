# BiblioLocal

Proyecto académico SC-502, Universidad Fidélitas. Aplicación de uso interno para una biblioteca, desarrollada con PHP, MySQL, Bootstrap y MVC básico.

## Instalación en XAMPP

1. Copiar el proyecto en `htdocs/BiblioLocal`.
2. Iniciar Apache y MySQL.
3. En phpMyAdmin importar `sql/01_estructura_bibliolocal.sql` y luego `sql/02_datos_prueba_bibliolocal.sql` una sola vez en una base vacía.
4. Revisar los datos de conexión en `config/database.php`. Los valores incluidos son los locales de XAMPP.
5. Abrir `http://localhost/BiblioLocal/`.

Cuentas de demostración: admin@bibliolocal.test y bibliotecario1@bibliolocal.test a bibliotecario5@bibliolocal.test. Para establecer contraseñas de prueba conocidas, ejecutar **solo en una instalación de demostración** desde la carpeta del proyecto:
```
C:\xampp\php\php.exe reset_pass.php
```
Contraseñas locales de demostración: admin123 y biblio123 respectivamente. Cambiarlas para cualquier otro entorno.

## Reglas

- El administrador gestiona las cuentas del personal. Cada cuenta modifica su propio correo y contraseña.
- Los lectores no inician sesión. Máximo de tres préstamos pendientes por lector, por catorce días.
- Los ejemplares tienen un código propio y no pueden prestarse dos veces a la vez.
- Las devoluciones conservan el historial. No se desactivan lectores ni ejemplares con préstamos pendientes.
- Desde Libros se pueden añadir títulos con varias copias, prestar, devolver y deshabilitar ejemplares disponibles. Administración permite incorporar copias a un título existente.

## Comprobación

Ejecutar desde la terminal local `php pruebas/probar_modelos.php` y seguir `pruebas/aceptacion.md` para comprobar las operaciones y los roles en el navegador.
