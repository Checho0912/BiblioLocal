<?php
require_once 'includes/permisos.php';
iniciarSesionSegura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir(estaAutenticado() ? 'index.php?modulo=libros' : 'index.php?modulo=login');
}

require_once 'config/database.php';

if (!estaAutenticado() || !sincronizarSesionConBd($conexion)) {
    redirigir('index.php?modulo=login');
}

$modulo = (string) ($_POST['modulo'] ?? '');
$accion = (string) ($_POST['accion'] ?? '');
$idPersonalActual = (int) $_SESSION['id_personal'];
$debeCambiarContrasena = ((int) ($_SESSION['cambiar_contrasena'] ?? 0) === 1);

if ($debeCambiarContrasena && $modulo !== 'perfil') {
    establecerFlash('warning', 'Debes actualizar tu contraseña temporal antes de realizar otras operaciones.');
    redirigir('index.php?modulo=perfil');
}

$destinoPorDefecto = match ($modulo) {
    'ejemplares' => 'index.php?modulo=libros&pagina=administracion',
    'libros', 'usuarios', 'prestamos', 'perfil', 'personal' => 'index.php?modulo=' . $modulo,
    default => 'index.php?modulo=libros',
};

try {
    verificarCsrf();

    switch ($modulo) {
        case 'libros':
            require_once 'controllers/LibroController.php';
            $ctrl = new LibroController($conexion);

            if ($accion === 'guardar') {
                $cantidad = (int) ($_POST['cantidad_ejemplares'] ?? 0);
                $resultado = $ctrl->guardarConEjemplares($_POST, $cantidad);
                if (!empty($resultado['codigos'])) {
                    $muestra = implode(', ', array_slice($resultado['codigos'], 0, 5));
                    $extra = count($resultado['codigos']) > 5 ? ' y más' : '';
                    establecerFlash(
                        'success',
                        'Libro registrado con ' . count($resultado['codigos']) . " ejemplar(es): $muestra$extra."
                    );
                } else {
                    establecerFlash('success', 'Libro registrado correctamente.');
                }
            } elseif ($accion === 'editar') {
                $ctrl->editar($_POST['id'] ?? 0, $_POST);
                establecerFlash('success', 'Libro actualizado correctamente.');
            } elseif ($accion === 'eliminar') {
                if (!$ctrl->eliminar($_POST['id'] ?? 0)) {
                    establecerFlash('danger', 'No se puede eliminar: el título tiene ejemplares asociados.');
                } else {
                    establecerFlash('success', 'Libro eliminado del catálogo.');
                }
            } else {
                establecerFlash('warning', 'Acción no reconocida.');
            }
            break;

        case 'ejemplares':
            require_once 'controllers/EjemplarController.php';
            $ctrl = new EjemplarController($conexion);

            if ($accion === 'agregar') {
                $ids = $ctrl->agregar($_POST['id_libro'] ?? 0, $_POST['cantidad'] ?? 1);
                $codigos = array_map(fn($id) => sprintf('LIB-%06d', $id), $ids);
                $muestra = implode(', ', array_slice($codigos, 0, 5));
                $extra = count($codigos) > 5 ? ' y más' : '';
                establecerFlash('success', 'Se agregaron ' . count($codigos) . " ejemplar(es): $muestra$extra.");
            } elseif ($accion === 'habilitar') {
                if ($ctrl->habilitar($_POST['id'] ?? 0)) {
                    establecerFlash('success', 'Ejemplar habilitado nuevamente.');
                } else {
                    establecerFlash('warning', 'El ejemplar ya se encontraba habilitado.');
                }
            } elseif ($accion === 'deshabilitar') {
                if (!$ctrl->deshabilitar($_POST['id'] ?? 0)) {
                    establecerFlash('danger', 'No se puede deshabilitar: el ejemplar tiene un préstamo activo.');
                } else {
                    establecerFlash('success', 'Ejemplar deshabilitado correctamente.');
                }
            } elseif ($accion === 'eliminar') {
                if (!$ctrl->eliminar($_POST['id'] ?? 0)) {
                    establecerFlash('danger', 'No se puede eliminar: tiene historial de préstamos. Puedes deshabilitarlo.');
                } else {
                    establecerFlash('success', 'Ejemplar eliminado correctamente.');
                }
            } else {
                establecerFlash('warning', 'Acción no reconocida.');
            }
            break;

        case 'usuarios':
            require_once 'controllers/UsuarioController.php';
            $ctrl = new UsuarioController($conexion);

            if ($accion === 'guardar') {
                $ctrl->guardar($_POST);
                establecerFlash('success', 'Usuario registrado correctamente.');
            } elseif ($accion === 'editar') {
                $ctrl->editar($_POST['id'] ?? 0, $_POST);
                establecerFlash('success', 'Datos del usuario actualizados.');
            } elseif ($accion === 'activar') {
                if ($ctrl->activar($_POST['id'] ?? 0)) {
                    establecerFlash('success', 'Usuario reactivado correctamente.');
                } else {
                    establecerFlash('warning', 'El usuario ya estaba activo.');
                }
            } elseif ($accion === 'desactivar') {
                if (!$ctrl->desactivar($_POST['id'] ?? 0)) {
                    establecerFlash('danger', 'No se puede desactivar: el usuario tiene préstamos pendientes.');
                } else {
                    establecerFlash('success', 'Usuario desactivado correctamente.');
                }
            } elseif ($accion === 'eliminar') {
                if (!$ctrl->eliminar($_POST['id'] ?? 0)) {
                    establecerFlash('danger', 'No se puede eliminar: tiene historial de préstamos. Puedes desactivarlo.');
                } else {
                    establecerFlash('success', 'Usuario eliminado correctamente.');
                }
            } else {
                establecerFlash('warning', 'Acción no reconocida.');
            }
            break;

        case 'prestamos':
            require_once 'controllers/PrestamoController.php';
            $ctrl = new PrestamoController($conexion);

            if ($accion === 'asignar') {
                $ctrl->asignar($_POST['id_usuario'] ?? 0, $_POST['id_ejemplar'] ?? 0);
                $fechaLimite = date('d/m/Y', strtotime('+14 days'));
                establecerFlash('success', "Préstamo registrado correctamente. Fecha límite: $fechaLimite.");
            } elseif ($accion === 'devolver') {
                if ($ctrl->devolver($_POST['id'] ?? 0)) {
                    establecerFlash('success', 'Devolución registrada correctamente.');
                } else {
                    establecerFlash('warning', 'Este préstamo ya fue devuelto anteriormente.');
                }
            } else {
                establecerFlash('warning', 'Acción no reconocida.');
            }
            break;

        case 'perfil':
            require_once 'controllers/PersonalController.php';
            $ctrl = new PersonalController($conexion);

            if ($accion === 'cambiar_correo') {
                $nuevoCorreo = trim((string) ($_POST['correo'] ?? ''));
                $ctrl->cambiarCorreo($idPersonalActual, $nuevoCorreo);
                $_SESSION['correo'] = $nuevoCorreo;
                establecerFlash('success', 'Correo electrónico actualizado correctamente.');
            } elseif ($accion === 'cambiar_contrasena') {
                $actual = (string) ($_POST['contrasena_actual'] ?? '');
                $nueva = (string) ($_POST['contrasena_nueva'] ?? '');
                $confirmar = (string) ($_POST['contrasena_confirmar'] ?? '');
                if ($nueva !== $confirmar) {
                    throw new Exception('La nueva contraseña y su confirmación no coinciden.');
                }
                if (!$ctrl->cambiarContrasena($idPersonalActual, $actual, $nueva)) {
                    throw new Exception('La contraseña actual ingresada es incorrecta.');
                }
                $_SESSION['cambiar_contrasena'] = 0;
                establecerFlash('success', 'Contraseña actualizada correctamente.');
            } else {
                establecerFlash('warning', 'Acción no reconocida.');
            }
            break;

        case 'personal':
            require_once 'controllers/PersonalController.php';
            $ctrl = new PersonalController($conexion);

            if ($accion === 'guardar') {
                $pass = (string) ($_POST['contrasena'] ?? '');
                $confirmar = (string) ($_POST['contrasena_confirmar'] ?? $pass);
                if ($pass !== $confirmar) {
                    throw new Exception('La contraseña inicial y su confirmación no coinciden.');
                }
                $ctrl->guardar($_POST);
                establecerFlash('success', 'Bibliotecario creado. Deberá cambiar su contraseña temporal al iniciar sesión.');
            } elseif ($accion === 'editar') {
                $ctrl->editarDatos($_POST['id'] ?? 0, $_POST['nombre'] ?? '', $_POST['telefono'] ?? '');
                establecerFlash('success', 'Datos del personal actualizados.');
            } elseif ($accion === 'suspender') {
                if ($ctrl->suspender($_POST['id'] ?? 0)) {
                    establecerFlash('success', 'Cuenta suspendida correctamente.');
                } else {
                    establecerFlash('warning', 'No fue posible suspender esta cuenta.');
                }
            } elseif ($accion === 'activar') {
                if ($ctrl->activar($_POST['id'] ?? 0)) {
                    establecerFlash('success', 'Cuenta reactivada correctamente.');
                } else {
                    establecerFlash('warning', 'No fue posible reactivar esta cuenta.');
                }
            } elseif ($accion === 'eliminar') {
                if ($ctrl->eliminar($_POST['id'] ?? 0)) {
                    establecerFlash('success', 'Cuenta marcada como eliminada. El historial de préstamos se conserva intacto.');
                } else {
                    establecerFlash('warning', 'No fue posible marcar esta cuenta como eliminada.');
                }
            } else {
                establecerFlash('warning', 'Acción no reconocida.');
            }
            break;

        default:
            establecerFlash('warning', 'Módulo no reconocido.');
            break;
    }
} catch (PDOException $error) {
    establecerFlash('danger', 'No se pudo completar la operación en la base de datos.');
} catch (Exception $error) {
    establecerFlash('danger', $error->getMessage());
}

redirigir(construirUrlRetorno($destinoPorDefecto));
