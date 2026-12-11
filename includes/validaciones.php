<?php
// Validamos también en PHP porque no podemos depender solo del navegador.
function textoValido($valor, $campo, $maximo) {
    if (!is_string($valor) || trim($valor) === '' || !preg_match('//u', $valor) || iconv_strlen(trim($valor), 'UTF-8') > $maximo) {
        throw new Exception('Revisa el campo ' . $campo . '.');
    }
}

function enteroValido($valor, $campo, $minimo = 1, $maximo = PHP_INT_MAX) {
    $numero = filter_var($valor, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $minimo, 'max_range' => $maximo]
    ]);
    if ($numero === false) {
        throw new Exception('Revisa el campo ' . $campo . '.');
    }
    return $numero;
}

function correoValido($valor, $opcional = false) {
    if (!is_string($valor)) {
        throw new Exception('Correo inválido.');
    }
    $valor = trim($valor);
    if ($opcional && $valor === '') {
        return '';
    }
    if (strlen($valor) > 150 || !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Correo inválido.');
    }
    return $valor;
}

function validarContrasena($valor) {
    if (!is_string($valor) || strlen($valor) < 6 || strlen($valor) > 72 || strpos($valor, chr(0)) !== false) {
        throw new Exception('La contraseña debe tener entre 6 y 72 bytes.');
    }
}

function validarDatos($modulo, $accion, $datos) {
    if (in_array($accion, ['editar', 'eliminar', 'activar', 'desactivar', 'suspender', 'habilitar', 'deshabilitar', 'devolver'], true)) {
        enteroValido($datos['id'] ?? null, 'identificador');
    }
    if ($modulo === 'libros' && in_array($accion, ['guardar', 'editar'], true)) {
        foreach (['titulo' => 200, 'autor' => 150, 'editorial' => 150, 'genero' => 100, 'idioma' => 50] as $campo => $maximo) {
            textoValido($datos[$campo] ?? null, $campo, $maximo);
        }
        if (($datos['anio_publicacion'] ?? '') !== '') {
            enteroValido($datos['anio_publicacion'], 'año de publicación', 1450, (int) date('Y'));
        }
        if (isset($datos['descripcion']) && (!is_string($datos['descripcion']) || strlen($datos['descripcion']) > 65535)) {
            throw new Exception('Descripción inválida.');
        }
        if ($accion === 'guardar') {
            enteroValido($datos['cantidad'] ?? null, 'cantidad de ejemplares', 1, 100);
        }
    }
    if (in_array($modulo, ['usuarios', 'personal'], true) && in_array($accion, ['guardar', 'editar'], true)) {
        textoValido($datos['nombre'] ?? null, 'nombre', 120);
        $telefono = $datos['telefono'] ?? null;
        textoValido($telefono, 'teléfono', 20);
        if (!preg_match('/^[0-9+\s-]+$/D', $telefono) || strlen(preg_replace('/\D/', '', $telefono)) < 8) {
            throw new Exception('El teléfono debe contener al menos ocho dígitos.');
        }
        if ($modulo === 'usuarios' || $accion === 'guardar') {
            correoValido($datos['correo'] ?? '', $modulo === 'usuarios');
        }
        if ($modulo === 'personal' && $accion === 'guardar') {
            validarContrasena($datos['contrasena'] ?? '');
        }
    }
    if ($modulo === 'ejemplares' && $accion === 'agregar') {
        enteroValido($datos['id_libro'] ?? null, 'libro');
        enteroValido($datos['cantidad'] ?? null, 'cantidad de ejemplares', 1, 100);
    }
    if ($modulo === 'prestamos' && $accion === 'asignar') {
        enteroValido($datos['id_usuario'] ?? null, 'usuario');
        enteroValido($datos['id_ejemplar'] ?? null, 'ejemplar');
    }
}
