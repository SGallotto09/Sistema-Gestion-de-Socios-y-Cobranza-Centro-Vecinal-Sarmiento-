<?php

function validarCampos($input) {
    // SANITIZAR
    $apellido = preg_replace('/\s+/', ' ', trim($input['apellido'] ?? ''));
    $nombre = preg_replace('/\s+/', ' ', trim($input['nombre'] ?? ''));
    $dni = preg_replace('/\s+/', '', trim($input['dni'] ?? ''));
    $telefono = preg_replace('/\s+/', '', trim($input['telefono'] ?? ''));
    $barrio = preg_replace('/\s+/', ' ', trim($input['barrio'] ?? ''));
    $calle = preg_replace('/\s+/', ' ', trim($input['calle'] ?? ''));
    $altura = trim($input['altura'] ?? '');

    // SI LA DIRECCIÓN NO TIENE NÚMERO (S/N) SE GUARDA COMO 0. LAS PANTALLAS LO VUELVEN A MOSTRAR COMO S/N
    if (preg_match('/^s\s*\/?\s*n$/i', $altura)) $altura = '0';

    // VALIDACIONES
    if ($apellido === '') throw new Exception('El apellido es obligatorio.');
    if (strlen($apellido) < 2 || strlen($apellido) > 50) throw new Exception('El apellido debe tener entre 2 y 50 caracteres.');
    if ($nombre === '') throw new Exception('El nombre es obligatorio.');
    if (strlen($nombre) < 2 || strlen($nombre) > 50) throw new Exception('El nombre debe tener entre 2 y 50 caracteres.');
    if ($dni === '') throw new Exception('El DNI es obligatorio.');
    if (!ctype_digit($dni) || strlen($dni) < 7 || strlen($dni) > 8) throw new Exception('El DNI debe tener 7 u 8 números.');
    if ($telefono === '') throw new Exception('El teléfono es obligatorio.');
    if (!ctype_digit($telefono) || strlen($telefono) < 8 || strlen($telefono) > 15) throw new Exception('El teléfono es inválido.');
    if ($barrio === '') throw new Exception('El barrio es obligatorio.');
    if (strlen($barrio) > 50) throw new Exception('El barrio no puede superar los 50 caracteres.');
    if ($calle === '') throw new Exception('La calle es obligatoria.');
    if (strlen($calle) > 100) throw new Exception('La calle no puede superar los 100 caracteres.');
    if ($altura === '') throw new Exception('La altura es obligatoria.');
    if (!ctype_digit($altura)) throw new Exception('La altura debe ser un número, o S/N si la dirección no tiene.');

    // RETORNO TODOS LOS VALORES DE MI INPUT YA SANITIZADOS Y VALIDADOS PARA EJECUTAR LA QUERY
    return [
        'nombre'     => $nombre,
        'apellido'   => $apellido,
        'dni'        => $dni,
        'telefono'   => $telefono,
        'barrio'     => $barrio,
        'calle'      => $calle,
        'altura'     => $altura,
    ];
}

function validarId($input) {
    $id = filter_var($input['id'] ?? '', FILTER_SANITIZE_NUMBER_INT);
    if (!ctype_digit($id)) throw new Exception('ID inválido.');
    
    return $id;
}

?>