# BiblioLocal

Aplicación web interna para el personal de una pequeña biblioteca municipal, desarrollada para el curso **SC-502 Ambiente Web Cliente Servidor** (Universidad Fidélitas).

## Tecnologías
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript (ES6)
- **Backend:** PHP 8 (estructura MVC sencilla sin frameworks, `index.php` + `acciones.php`, sesiones y CSRF)
- **Base de datos:** MySQL / MariaDB (PDO con consultas preparadas y transacciones)

## Requisitos e instalación local (XAMPP)
1. Copiar o clonar el repositorio dentro de `C:\xampp\htdocs\BiblioLocal` (o ejecutar con el servidor integrado de PHP).
2. Iniciar **Apache** y **MySQL** en el panel de control de XAMPP.
3. Abrir **phpMyAdmin** (`http://localhost/phpmyadmin`) y ejecutar los scripts SQL en orden:
   - `sql/01_estructura_bibliolocal.sql` (crea la base `bibliolocal_db` y las 5 tablas).
   - `sql/02_datos_prueba_bibliolocal.sql` (carga personal, 50 usuarios, 30 libros, 104 ejemplares y 70 préstamos con fechas dinámicas).
   - *(Opcional)* Si no conoces las contraseñas originales de los hashes en `02_datos_prueba_bibliolocal.sql`, puedes ejecutar `sql/03_claves_demo.sql` para establecer las claves de prueba de abajo.
4. Verificar `config/database.php` (puedes copiarlo desde `config/database.example.php` si no existe).
5. Abrir en el navegador: `http://localhost/BiblioLocal/`

## Credenciales opcionales (tras ejecutar `sql/03_claves_demo.sql`)
| Rol | Correo | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin@bibliolocal.test` | `Admin1234!` |
| **Bibliotecario** (cuentas 1 a 5) | `bibliotecario1@bibliolocal.test` | `Biblio1234!` |

> **Nota:** Se conservaron intactos los hashes originales en `sql/02_datos_prueba_bibliolocal.sql` para no afectar el acceso de compañeros que ya tienen sus claves locales. Al crear un nuevo bibliotecario desde *Personal*, la cuenta se marca con `cambiar_contrasena = 1` y deberá actualizar su clave en *Mi perfil* al iniciar sesión.

## Arquitectura y módulos implementados
- `index.php`: router de vistas (`GET`), autenticación y cierre de sesión (`views/login/inicio.php`).
- `acciones.php`: procesador centralizado de operaciones `POST` con verificación CSRF, sincronización de sesión activa contra BD y mensajes flash.
- **Libros y Ejemplares (RF04 y RF05):** filtros por búsqueda, género, idioma y disponibilidad; filas desplegables con ejemplares `LIB-XXXXXX`, alta de libros con copias iniciales, estados reales (*Disponible*, *Prestado*, *Vencido*, *Deshabilitado*) y acciones rápidas.
- **Usuarios (RF06):** CRUD completo, filtros (incluyendo usuarios con atrasos), resaltado de filas con préstamos vencidos, contador `X / 3` y ficha individual (`views/usuarios/detalle.php`) con préstamos activos e historial.
- **Préstamos y Devoluciones (RF07 y RF08):** tarjetas resumen, filtros, límite de 3 préstamos, plazo de 14 días, días de atraso, personal que registró y registro de devolución.
- **Mi Perfil (RF03):** datos de la cuenta logueada y formularios funcionales para actualizar correo y contraseña.
- **Personal (RF02, solo Administrador):** alta de bibliotecarios, edición de nombre/teléfono, suspensión, reactivación y borrado lógico.

## Pruebas rápidas por terminal
```bash
php pruebas/probar_modelos.php
```
