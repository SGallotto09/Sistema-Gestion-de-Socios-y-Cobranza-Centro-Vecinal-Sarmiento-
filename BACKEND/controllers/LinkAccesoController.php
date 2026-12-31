<?php

require_once '../utils/sesion.php';

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$method = $_SERVER['REQUEST_METHOD'];

$cadenaConexion = Conexion::getInstance()->getConexion();
$linkAcceso = new LinkAcceso();

try {
    if ($method === 'POST') {
        leerSesion();
        $idAdministrador = exigirAdministrador();

        createLinkController($linkAcceso, $cadenaConexion, $idAdministrador, $input['idCobrador'] ?? null, $input['duracionToken'] ?? null);
    }
    elseif ($method === 'GET') {
        validarLinkAccesoController($linkAcceso, $cadenaConexion, $_GET['token'] ?? null);
    }
    else {
        http_response_code(405);
        echo json_encode([
            'message' => 'Método no permitido.'
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'message' => 'Ocurrió un error en el servidor.'
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'message' => $e->getMessage()
    ]);
}

function createLinkController($_linkAcceso, $_cadenaConexion, $_idAdministrador, $_idCobrador, $_duracionToken) {
    if ($_idAdministrador === null) throw new Exception('Se requiere del ID del administrador');
    if (!filter_var($_idAdministrador, FILTER_VALIDATE_INT) || $_idAdministrador <= 0) throw new Exception('El ID del administrador no es válido.');

    if ($_idCobrador === null) throw new Exception('Se requiere del ID del cobrador');
    if (!filter_var($_idCobrador, FILTER_VALIDATE_INT) || $_idCobrador <= 0) throw new Exception('El ID del cobrador no es válido.');

    if ($_duracionToken === null) throw new Exception('Se requiere la duración del enlace.');
    if (!filter_var($_duracionToken, FILTER_VALIDATE_INT) || $_duracionToken <= 0) throw new Exception('La duración del token no es válida.');
    if ($_duracionToken > 24) throw new Exception('La duración máxima del enlace es de 24 horas.');

    $linkCreado = $_linkAcceso->createLinkAcceso($_cadenaConexion, $_idAdministrador, $_idCobrador, $_duracionToken);

    if (!$linkCreado) {
        throw new Exception('No se ha podido crear el link de acceso.');
    }

    // EL LINK SALE CON LA MISMA DIRECCIÓN QUE ESTÁ USANDO ADMINISTRACIÓN: CON EL SISTEMA PUBLICADO LLEVA EL DOMINIO Y NO localhost
    $protocolo = ($_SERVER['HTTPS'] ?? 'off') !== 'off' ? 'https' : 'http';
    $url = "$protocolo://{$_SERVER['HTTP_HOST']}/Proyecto/BACKEND/controllers/LinkAccesoController.php?token=" . urlencode($linkCreado['token']);

    $linkCreado['url'] = $url;

    http_response_code(201);
    echo json_encode([
        'message' => '¡Enlace de acceso generado con éxito!',
        'linkAcceso' => $linkCreado
    ]);
}

function validarLinkAccesoController($_linkAcceso, $_cadenaConexion, $_token) {
    $linkValidado = is_string($_token) ? $_linkAcceso->validarLinkAcceso($_cadenaConexion, $_token) : false;

    if ($linkValidado) {
        session_start();
        session_regenerate_id(true);

        $_SESSION['id_cobrador'] = $linkValidado['destinado_a'];
        $_SESSION['id_link'] = $linkValidado['id'];
    }

    // SI EL LINK VENCIÓ O NO ES VÁLIDO, ESA MISMA PÁGINA LE AVISA QUE TIENE QUE PEDIR OTRO
    header("Location: /Proyecto/FRONTEND/PAGES/cobrador.php");
    exit;
}

?>
