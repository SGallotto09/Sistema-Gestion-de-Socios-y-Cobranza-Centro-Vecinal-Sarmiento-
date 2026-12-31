<?php

// AVISO DE CAMBIOS EN VIVO. CADA VEZ QUE SE GUARDA ALGO QUE SE VE EN COBRANZA, SE ESCRIBE UNA MARCA NUEVA EN UN ARCHIVO TEMPORAL.
// LAS PANTALLAS ABIERTAS ESPERAN A QUE ESA MARCA CAMBIE (VER CobranzaEnVivoController.php): MIRAR UN ARCHIVO CASI NO CUESTA,
// EN CAMBIO CONSULTAR LA BASE VARIAS VECES POR SEGUNDO SÍ

function archivoDeCambios() {
    return sys_get_temp_dir() . '/cobranza_' . md5(__DIR__) . '.txt';
}

// SI EL ARCHIVO NO SE PUDIERA ESCRIBIR, LO QUE SE ESTABA GUARDANDO SIGUE SU CURSO: SOLO SE PIERDE EL AVISO
function avisarCambio() {
    @file_put_contents(archivoDeCambios(), uniqid('', true));
}

function leerMarcaDeCambios() {
    return (string)@file_get_contents(archivoDeCambios());
}
