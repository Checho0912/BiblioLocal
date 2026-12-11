# Pruebas de aceptación

Realizar con la base de datos de demostración.

| Requisito | Prueba | Resultado esperado |
| --- | --- | --- |
| RF01 | Iniciar y cerrar sesión con ambos roles. Acceder a Personal como bibliotecario. | Solo personal autorizado; acceso a Personal denegado al bibliotecario. |
| RF02 | Crear, editar, suspender, reactivar y eliminar bibliotecario. Probar una sesión ya iniciada al suspender. | Se conservan los datos y se bloquea la sesión suspendida. |
| RF03 | Cambiar correo y contraseña; intentar correo repetido y clave actual incorrecta. | Solo se modifica la cuenta propia; los datos incorrectos se rechazan. |
| RF04 | Crear título con tres ejemplares, editarlo y buscar por título, autor, editorial, género, idioma y disponibilidad. | Se guardan los datos y funcionan los filtros. |
| RF05 | Añadir copias, deshabilitar y habilitar una. | Códigos únicos y disponibilidad correcta. |
| RF06 | Crear, editar, consultar y desactivar lector sin préstamos. | Datos y ficha correctos. |
| RF07 | Prestar tres ejemplares a un lector; intentar un cuarto y un duplicado. | Cuarto y duplicado rechazados; plazo de 14 días. |
| RF08 | Devolver desde Libros, comprobar historial y repetir devolución. Consultar vencidos. | Se libera ejemplar, se conserva historial y se rechaza segunda devolución. |
| RF09 | Navegar por los módulos de ambos roles y acceder sin sesión. | Navegación según rol; sin catálogo público. |

También comprobar campos obligatorios, correo, teléfono, año de publicación, cantidad de copias y que no se deshabiliten ejemplares prestados ni se desactiven lectores con préstamos pendientes.
