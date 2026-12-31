<?php

// AGREGA A CADA ARCHIVO LA FECHA DE SU ÚLTIMO CAMBIO (style.css?v=...). ASÍ EL NAVEGADOR LO GUARDA Y NO LO VUELVE A PEDIR,
// PERO CUANDO EL ARCHIVO CAMBIA LO BAJA DE NUEVO SIN QUE NADIE TENGA QUE APRETAR CTRL + F5
function recurso($ruta) {
    return "../$ruta?v=" . filemtime(__DIR__ . "/../../$ruta");
}

// ARCHIVOS JS QUE SE IMPORTAN DESDE OTROS, CON SU VERSIÓN: ['../JS/api/pedir.js' => '../JS/api/pedir.js?v=...', ...]
function modulosCompartidos() {
    $modulos = [];
    $archivos = [
        ...glob(__DIR__ . '/../../JS/api/*.js'),
        ...glob(__DIR__ . '/../../JS/utils/*.js'),
        __DIR__ . '/../../JS/controllers/ModalErrorController.js'
    ];

    foreach ($archivos as $archivo) {
        $ruta = 'JS/' . basename(dirname($archivo)) . '/' . basename($archivo);
        $modulos["../$ruta"] = recurso($ruta);
    }

    return $modulos;
}

// TRAE DE LA BASE LO QUE LA PANTALLA NECESITA, PARA QUE LLEGUE CON LOS DATOS PUESTOS Y NO APAREZCA VACÍA.
// SI LA BASE NO RESPONDE DEVUELVE null Y LA PANTALLA MUESTRA EL MODAL DE ERROR
function cargarDatosIniciales($consulta) {
    try {
        return $consulta(Conexion::getInstance()->getConexion());
    } catch (PDOException $e) {
        return null;
    }
}

?>
