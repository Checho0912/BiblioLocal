# BiblioLocal

Proyecto académico SC-502 — Universidad Fidélitas.
Sistema interno para la gestión de libros, ejemplares, usuarios y préstamos.

## Instalación en XAMPP

1. Copiar la carpeta del proyecto en `C:\xampp\htdocs\BiblioLocal`.
2. Iniciar Apache y MySQL en XAMPP.
3. Si es una instalación nueva, importar en phpMyAdmin `sql/01_estructura_bibliolocal.sql` y luego `sql/02_datos_prueba_bibliolocal.sql` (una vez, en una base vacía).
4. Revisar los datos de conexión de `config/database.php` si se usan otros valores de MySQL.
5. Abrir `http://localhost/BiblioLocal/`.

### Cuentas de demostración

- Administrador: `admin@bibliolocal.test` / `admin123`.
- Bibliotecarios: `bibliotecario1@bibliolocal.test` hasta `bibliotecario5@bibliolocal.test` / `biblio123`.

Si ya se había importado la base de prueba y las claves anteriores no funcionan, ejecutar `C:\xampp\php\php.exe reset_pass.php` desde la carpeta del proyecto. Solo utilizar este archivo con datos ficticios. Las claves de demostración no deben usarse en una instalación real.

## Reglas del sistema

- Solo el personal puede iniciar sesión. El administrador gestiona las cuentas de los bibliotecarios.
- Los lectores pueden tener hasta tres préstamos pendientes, con un plazo de catorce días.
- Cada ejemplar posee un código único y no puede prestarse si está deshabilitado o ya prestado.
- Las devoluciones conservan el historial. No se desactivan lectores ni ejemplares con préstamos pendientes.
- Se pueden registrar títulos con varias copias y gestionar préstamos directamente desde Libros.

Las pruebas de aceptación están en `pruebas/aceptacion.md`.
