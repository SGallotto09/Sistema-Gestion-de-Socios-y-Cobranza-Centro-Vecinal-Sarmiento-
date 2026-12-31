<?php

require_once '../utils/sesion.php';
require_once '../utils/cambios.php';
require_once '../models/Visita.php';
require_once '../models/Cuota.php';

leerSesion();
$idUsuario = exigirAdministradorOCobrador();

header('Content-Type: application/json');

$cadenaConexion = Conexion::getInstance()->getConexion();
$visitaModel = new VisitaModel();

$input = json_decode(file_get_contents('php://input'), true);

try {
    match ($_SERVER['REQUEST_METHOD']) {
        'POST'  => createVisitaSocio($visitaModel, $cadenaConexion, $input['idCuota'] ?? null, $idUsuario),
        default => throw new Exception('Método HTTP no permitido')
    };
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

function createVisitaSocio($_visitaModel, $_cadenaConexion, $_idCuota, $_idUsuario) {
    if ($_idCuota === null) throw new Exception('Se requiere un número de cuota.');
    if (!filter_var($_idCuota, FILTER_VALIDATE_INT) || $_idCuota <= 0) throw new Exception('El número de cuota no es válido.');

    $cuota = new CuotaModel();
    $existeCuota = $cuota->getCuotaById($_cadenaConexion, $_idCuota);

    if (!$existeCuota) throw new Exception('La cuota que se intenta cobrar no está registrada.');

    $visitado = $_visitaModel->createVisita($_cadenaConexion, $_idCuota, $_idUsuario);

    if (!$visitado) throw new Exception('Ocurrió un error al guardar el registro.');

    avisarCambio();

    http_response_code(201);
    echo json_encode([
        'message' => 'Visita registrada con éxito.'
    ]);
}
?>
