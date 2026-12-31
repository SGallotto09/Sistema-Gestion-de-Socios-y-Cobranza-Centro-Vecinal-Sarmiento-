<?php

require_once '../utils/sesion.php';
require_once '../models/Cuota.php';

leerSesion();
exigirAdministrador();

header('Content-Type: application/json');

$cadenaConexion = Conexion::getInstance()->getConexion();

try {
    match ($_GET['accion'] ?? null) {
        'historialSocio' => getHistorialCuotasSocioController($cadenaConexion, $_GET['idSocio'] ?? null),
        default          => throw new Exception('Acción no válida.')
    };
}
catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'message' => 'Ocurrió un error en el servidor.'
    ]);
}
catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'message' => $e->getMessage()
    ]);
}

function getHistorialCuotasSocioController($_cadenaConexion, $_idSocio) {
    if (!filter_var($_idSocio, FILTER_VALIDATE_INT) || $_idSocio <= 0) {
        throw new Exception('El número de socio no es válido.');
    }

    $cuotaModel = new CuotaModel();
    $historial = $cuotaModel->getHistorialCuotasSocio($_cadenaConexion, $_idSocio);

    http_response_code(200);
    echo json_encode($historial);
}
?>
