<?php
session_start();

if (empty($_SESSION['id_personal'])) {
    header('Location: index.php?modulo=login');
    exit;
}

require_once 'config/database.php';
require_once 'includes/permisos.php';

$modulo = $_POST['modulo'] ?? '';
$accion = $_POST['accion'] ?? '';
$mensaje = '';

try {
    switch ($modulo) {

        case 'libros':
            require_once 'controllers/LibroController.php';
            $ctrl = new LibroController($conexion);

            if ($accion === 'guardar') {
                $ctrl->guardar($_POST);
                $mensaje = 'Libro registrado.';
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
                $ctrl->activar($_POST['id']);
                $mensaje = 'Usuario activado.';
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
                $ctrl->editarDatos($_POST['id'], $_POST['nombre'], $_POST['telefono']);
                $mensaje = 'Datos actualizados.';
            } elseif ($accion === 'suspender') {
                $ctrl->suspender($_POST['id']);
                $mensaje = 'Cuenta suspendida.';
            } elseif ($accion === 'activar') {
                $ctrl->activar($_POST['id']);
                $mensaje = 'Cuenta activada.';
            } elseif ($accion === 'eliminar') {
                $ctrl->eliminar($_POST['id']);
                $mensaje = 'Cuenta marcada como eliminada.';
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
                $ctrl->habilitar($_POST['id']);
                $mensaje = 'Ejemplar habilitado.';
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
            header("Location: index.php?modulo=libros&pagina=administracion&msg=" . urlencode($mensaje));
            exit;

        case 'prestamos':
            require_once 'controllers/PrestamoController.php';
            $ctrl = new PrestamoController($conexion);

            if ($accion === 'asignar') {
                $ctrl->asignar($_POST['id_usuario'], $_POST['id_ejemplar']);
                $mensaje = 'Préstamo registrado.';
            } elseif ($accion === 'devolver') {
                $ctrl->devolver($_POST['id']);
                $mensaje = 'Devolución registrada.';
            }
            header("Location: index.php?modulo=prestamos&msg=" . urlencode($mensaje));
            exit;
    }
} catch (Exception $e) {
    $redir = "index.php?modulo=$modulo&msg=" . urlencode($e->getMessage());
    if ($modulo === 'ejemplares') {
        $redir = "index.php?modulo=libros&pagina=administracion&msg=" . urlencode($e->getMessage());
    }
    header("Location: $redir");
    exit;
}

header('Location: index.php');
exit;