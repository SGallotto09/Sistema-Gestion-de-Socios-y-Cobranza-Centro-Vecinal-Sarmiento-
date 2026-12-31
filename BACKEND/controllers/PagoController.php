<?php

require_once '../utils/sesion.php';
require_once '../utils/cambios.php';
require_once '../models/Pago.php';
require_once '../models/Cuota.php';

leerSesion();
$idUsuario = exigirAdministradorOCobrador();

header('Content-Type: application/json');

$cadenaConexion = Conexion::getInstance()->getConexion();
$pagoModel = new PagoModel();

$input = json_decode(file_get_contents('php://input'), true);

try {
    match ($_SERVER['REQUEST_METHOD']) {
        'POST'      => guardarPagoCuota($pagoModel, $cadenaConexion, $input['id_cuota'] ?? null, $input['pagado'] ?? null, $idUsuario),
        default     => throw new Exception('Método HTTP no permitido')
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

// $_pagado: true REGISTRA EL PAGO, false LO ANULA
function guardarPagoCuota($_pagoModel, $_cadenaConexion, $_idCuota, $_pagado, $_idUsuario) {
    if ($_idCuota === null) throw new Exception('Se requiere un número de cuota.');
    if (!filter_var($_idCuota, FILTER_VALIDATE_INT) || $_idCuota <= 0) throw new Exception('El número de cuota no es válido.');
    if (!is_bool($_pagado)) throw new Exception('Se requiere indicar si la cuota está pagada.');
    if (!$_pagado && !esAdministrador()) responderError(403, 'Solo administración puede anular un pago.');

    $cuota = new CuotaModel();
    $existeCuota = $cuota->getCuotaById($_cadenaConexion, $_idCuota);

    if (!$existeCuota) throw new Exception('Este socio no tiene una cuota registrada.');

    $guardado = $_pagoModel->guardarEstadoPago($_cadenaConexion, $_idCuota, $_pagado, $_idUsuario);

    if (!$guardado) throw new Exception($_pagado ? 'Esta cuota ya figura como pagada.' : 'Esta cuota ya figura como no pagada.');

    avisarCambio();

    http_response_code(200);
    echo json_encode([
        'message' => $_pagado ? 'Pago registrado.' : 'Pago anulado.'
    ]);
}
?>
