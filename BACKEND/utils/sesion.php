<?php

// REGLAS DE ACCESO DEL SISTEMA. LAS USAN LAS PÁGINAS Y TODOS LOS CONTROLADORES:
//   ADMINISTRADOR: ENTRA CON USUARIO Y CONTRASEÑA.
//   COBRADOR: ENTRA CON EL LINK QUE LE ENVÍA ADMINISTRACIÓN, Y SU ACCESO DURA LO MISMO QUE EL LINK.

require_once __DIR__ . '/../database/database.php';
require_once __DIR__ . '/../models/LinkAcceso.php';

// LEE LA SESIÓN Y LA SUELTA ENSEGUIDA: SI QUEDA TOMADA, LOS PEDIDOS DE UNA MISMA PERSONA SE ATIENDEN DE A UNO
function leerSesion() {
    session_start();
    session_write_close();
}

function esAdministrador() {
    return isset($_SESSION['id']) && ($_SESSION['rol'] ?? '') === 'Administrador';
}

function esCobrador() {
    if (!isset($_SESSION['id_cobrador'], $_SESSION['id_link'])) return false;

    $linkAcceso = new LinkAcceso();

    return $linkAcceso->estaVigente(Conexion::getInstance()->getConexion(), $_SESSION['id_link']);
}

// LAS TRES FUNCIONES DE ABAJO DEVUELVEN EL ID DEL USUARIO, O CORTAN EL PEDIDO SI NO TIENE PERMISO

function exigirAdministrador() {
    if (esAdministrador()) return $_SESSION['id'];
    if (esCobrador()) responderError(403, 'No tiene permisos para realizar esta acción.');

    rechazarSinSesion();
}

function exigirCobrador() {
    if (esCobrador()) return $_SESSION['id_cobrador'];

    rechazarSinSesion();
}

function exigirAdministradorOCobrador() {
    if (esAdministrador()) return $_SESSION['id'];

    return exigirCobrador();
}

function rechazarSinSesion() {
    $mensaje = isset($_SESSION['id_cobrador'])
        ? 'Tu link de acceso venció. Pedile uno nuevo a administración.'
        : 'Usuario no autenticado.';

    responderError(401, $mensaje);
}

function responderError($codigo, $mensaje) {
    http_response_code($codigo);
    header('Content-Type: application/json');
    echo json_encode(['message' => $mensaje]);
    exit;
}
