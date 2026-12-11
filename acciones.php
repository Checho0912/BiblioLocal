<?php
session_start();

if (empty($_SESSION['id_personal'])) {
    header('Location: index.php?modulo=login');
    exit;
}

require_once 'config/database.php';
require_once 'includes/permisos.php';
require_once 'includes/validaciones.php';
verificarSesion($conexion);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$modulo = $_POST['modulo'] ?? '';
$accion = $_POST['accion'] ?? '';
$mensaje = '';
$accionesValidas = [
    'libros' => ['guardar', 'editar', 'eliminar'],
    'usuarios' => ['guardar', 'editar', 'activar', 'desactivar', 'eliminar'],
    'personal' => ['guardar', 'editar', 'suspender', 'activar', 'eliminar'],
    'ejemplares' => ['agregar', 'habilitar', 'deshabilitar', 'eliminar'],
    'prestamos' => ['asignar', 'devolver'],
    'perfil' => ['cambiar_correo', 'cambiar_contrasena']
];
if (!is_string($modulo) || !is_string($accion) || !isset($accionesValidas[$modulo]) || !in_array($accion, $accionesValidas[$modulo], true)) {
    http_response_code(400);
    exit('Acción no válida.');
}

try {
    if ($modulo === 'personal') {
        pedirAdmin();
    }
    validarDatos($modulo, $accion, $_POST);
    switch ($modulo) {

        case 'libros':
            require_once 'controllers/LibroController.php';
            $ctrl = new LibroController($conexion);

            if ($accion === 'guardar') {
                $ctrl->guardarConEjemplares($_POST, (int) $_POST['cantidad']);
                $mensaje = 'Libro y ejemplares registrados.';
            } elseif ($accion === 'editar') {
                $ctrl->editar($_POST['id'], $_POST);
                $mensaje = 'Libro actualizado.';
            } elseif ($accion === 'eliminar') {
                if (!$ctrl->eliminar($_POST['id'])) {
                    $mensaje = 'No se puede eliminar: tiene ejemplares asociados.';
                } else {
                    $mensaje = 'Libro eliminado.';
                }
            }
            header("Location: index.php?modulo=libros&msg=" . urlencode($mensaje));
            exit;

        case 'usuarios':
            require_once 'controllers/UsuarioController.php';
            $ctrl = new UsuarioController($conexion);

            if ($accion === 'guardar') {
                $ctrl->guardar($_POST);
                $mensaje = 'Usuario registrado.';
            } elseif ($accion === 'editar') {
                $ctrl->editar($_POST['id'], $_POST);
                $mensaje = 'Usuario actualizado.';
            } elseif ($accion === 'activar') {
                $mensaje = $ctrl->activar($_POST['id']) ? 'Usuario activado.' : 'El usuario no existe o ya estaba activo.';
            } elseif ($accion === 'desactivar') {
                if (!$ctrl->desactivar($_POST['id'])) {
                    $mensaje = 'No se puede desactivar: tiene préstamos pendientes.';
                } else {
                    $mensaje = 'Usuario desactivado.';
                }
            } elseif ($accion === 'eliminar') {
                if (!$ctrl->eliminar($_POST['id'])) {
                    $mensaje = 'No se puede eliminar: tiene historial de préstamos.';
                } else {
                    $mensaje = 'Usuario eliminado.';
                }
            }
            header("Location: index.php?modulo=usuarios&msg=" . urlencode($mensaje));
            exit;

        case 'personal':
            require_once 'controllers/PersonalController.php';
            $ctrl = new PersonalController($conexion);

            if ($accion === 'guardar') {
                $ctrl->guardar($_POST);
                $mensaje = 'Bibliotecario creado.';
            } elseif ($accion === 'editar') {
                $mensaje = $ctrl->editarDatos($_POST['id'], $_POST['nombre'], $_POST['telefono']) ? 'Datos actualizados.' : 'No hubo cambios o la cuenta no se puede editar.';
            } elseif ($accion === 'suspender') {
                $mensaje = $ctrl->suspender($_POST['id']) ? 'Cuenta suspendida.' : 'La cuenta no se pudo suspender.';
            } elseif ($accion === 'activar') {
                $mensaje = $ctrl->activar($_POST['id']) ? 'Cuenta activada.' : 'La cuenta no se pudo activar.';
            } elseif ($accion === 'eliminar') {
                $mensaje = $ctrl->eliminar($_POST['id']) ? 'Cuenta marcada como eliminada.' : 'La cuenta no se pudo eliminar.';
            }
            header("Location: index.php?modulo=personal&msg=" . urlencode($mensaje));
            exit;

        case 'ejemplares':
            require_once 'controllers/EjemplarController.php';
            $ctrl = new EjemplarController($conexion);

            if ($accion === 'agregar') {
                $ctrl->agregar($_POST['id_libro'], $_POST['cantidad']);
                $mensaje = 'Ejemplares agregados.';
            } elseif ($accion === 'habilitar') {
                $mensaje = $ctrl->habilitar($_POST['id']) ? 'Ejemplar habilitado.' : 'El ejemplar no existe o ya estaba habilitado.';
            } elseif ($accion === 'deshabilitar') {
                if (!$ctrl->deshabilitar($_POST['id'])) {
                    $mensaje = 'No se puede deshabilitar: está prestado.';
                } else {
                    $mensaje = 'Ejemplar deshabilitado.';
                }
            } elseif ($accion === 'eliminar') {
                if (!$ctrl->eliminar($_POST['id'])) {
                    $mensaje = 'No se puede eliminar: tiene historial de préstamos.';
                } else {
                    $mensaje = 'Ejemplar eliminado.';
                }
            }
            $pagina = !empty($_POST['volver_libros']) ? 'inicio' : 'administracion';
            header("Location: index.php?modulo=libros&pagina=$pagina&msg=" . urlencode($mensaje));
            exit;

        case 'prestamos':
            require_once 'controllers/PrestamoController.php';
            $ctrl = new PrestamoController($conexion);

            if ($accion === 'asignar') {
                $ctrl->asignar($_POST['id_usuario'], $_POST['id_ejemplar']);
                $mensaje = 'Préstamo registrado.';
            } elseif ($accion === 'devolver') {
                $mensaje = $ctrl->devolver($_POST['id']) ? 'Devolución registrada.' : 'El préstamo no existe o ya fue devuelto.';
            }
            if (!empty($_POST['volver_libros'])) {
                header('Location: index.php?modulo=libros&msg=' . urlencode($mensaje));
                exit;
            }
            if (!empty($_POST['volver_usuario'])) {
                $idUsr = (int) $_POST['volver_usuario'];
                header("Location: index.php?modulo=usuarios&pagina=detalle&id=$idUsr&msg=" . urlencode($mensaje));
                exit;
            }
            header("Location: index.php?modulo=prestamos&msg=" . urlencode($mensaje));
            exit;

        case 'perfil':
            require_once 'controllers/PersonalController.php';
            $ctrl = new PersonalController($conexion);

            if ($accion === 'cambiar_correo') {
                $correo = correoValido($_POST['correo'] ?? '');
                if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                    $mensaje = 'El correo electrónico no tiene un formato válido.';
                } else {
                    $ctrl->cambiarCorreo($_SESSION['id_personal'], $correo);
                    $mensaje = 'Correo actualizado correctamente.';
                }
            } elseif ($accion === 'cambiar_contrasena') {
                $actual = $_POST['contrasena_actual'] ?? '';
                $nueva = $_POST['contrasena_nueva'] ?? '';
                $confirmar = $_POST['contrasena_confirmar'] ?? '';

                validarContrasena($nueva);
                if (!is_string($actual) || !is_string($confirmar)) {
                    throw new Exception('Datos de contraseña inválidos.');
                }
                if (strlen($nueva) < 6) {
                    $mensaje = 'La nueva contraseña debe tener al menos 6 caracteres.';
                } elseif ($nueva !== $confirmar) {
                    $mensaje = 'La nueva contraseña y su confirmación no coinciden.';
                } elseif (!$ctrl->cambiarContrasena($_SESSION['id_personal'], $actual, $nueva)) {
                    $mensaje = 'La contraseña actual es incorrecta.';
                } else {
                    $mensaje = 'Contraseña actualizada correctamente.';
                }
            }
            header("Location: index.php?modulo=perfil&msg=" . urlencode($mensaje));
            exit;
    }
} catch (Exception $e) {
    $error = $e instanceof PDOException ? 'No se pudo completar la operación. Revisa los datos.' : $e->getMessage();
    $redir = "index.php?modulo=$modulo&msg=" . urlencode($error);
    if (!empty($_POST['volver_libros']) && in_array($modulo, ['prestamos', 'ejemplares'], true)) {
        $redir = 'index.php?modulo=libros&msg=' . urlencode($error);
    } elseif ($modulo === 'ejemplares') {
        $redir = 'index.php?modulo=libros&pagina=administracion&msg=' . urlencode($error);
    } elseif ($modulo === 'prestamos' && !empty($_POST['volver_usuario'])) {
        $idUsr = (int) $_POST['volver_usuario'];
        $redir = 'index.php?modulo=usuarios&pagina=detalle&id=' . $idUsr . '&msg=' . urlencode($error);
    }
    header("Location: $redir");
    exit;
}

header('Location: index.php');
exit;