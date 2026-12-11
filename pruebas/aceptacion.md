# Pruebas de aceptación de BiblioLocal

Realizar en una base de datos de prueba, nunca con datos reales.

| Requisito | Prueba | Resultado esperado |
| --- | --- | --- |
| RF01 | Iniciar sesión con cada rol y cerrar sesión | Solo personal autorizado; el bibliotecario no accede a Personal ni a sus acciones |
| RF02 | Crear bibliotecario, modificar nombre/teléfono, suspender con una sesión abierta, reactivar y eliminar | Cambios persistentes; la sesión suspendida deja de operar; historial intacto |
| RF03 | Cambiar contraseña temporal, correo y contraseña; intentar repetir correo o usar contraseña actual incorrecta | Se exige cambiar temporal; no se aceptan correos duplicados ni contraseña actual incorrecta |
| RF04 | Crear un título con 3 ejemplares, editar y filtrar por título, autor, editorial, género, idioma y disponibilidad | Los datos persisten; cada filtro devuelve coincidencias |
| RF05 | Añadir dos copias al título anterior; deshabilitar y habilitar una | Cinco códigos distintos; cambia la disponibilidad |
| RF06 | Registrar lector, editar sus datos, abrir ficha y desactivar sin préstamos pendientes | Ficha e historial correctos; validación de correo y teléfono |
| RF07 | Prestar tres copias disponibles al lector y tratar de prestar una cuarta o volver a prestar una ya asignada | Tres préstamos; cuarto y duplicado rechazados; fecha límite 14 días después |
| RF08 | Devolver una copia desde Libros, comprobar historial e intentar repetir devolución; consultar vencidos de los datos de prueba | Copia disponible, historial conservado, segunda devolución rechazada; atrasos resaltados |
| RF09 | Acceder directamente a páginas sin sesión; revisar navegación y detalles | Redirección al login; navegación interna por rol; sin catálogo público |

Pruebas adicionales: intentar deshabilitar una copia prestada y desactivar un lector con préstamos abiertos; ambos intentos deben rechazarse. Probar campos obligatorios vacíos, correo inválido, año inválido y cantidades fuera del rango 1 a 100. Probar formularios sin token de sesión.
