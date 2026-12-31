<?php

require_once '../utils/sesion.php';
require_once '../models/SeguimientoCobrador.php';

leerSesion();
header('Content-Type: application/json');
header('Cache-Control: no-store, private');

$conexion = Conexion::getInstance()->getConexion();
$modelo = new SeguimientoCobradorModel();
$metodo = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

try {
    if ($metodo === 'GET') {
        exigirAdministrador();

        http_response_code(200);
        echo json_encode($modelo->getActivos($conexion));
        exit;
    }

    if ($metodo !== 'POST') {
        http_response_code(405);
        echo json_encode(['message' => 'Método HTTP no permitido.']);
        exit;
    }

    $idCobrador = (int)exigirCobrador();

    if (!is_array($input) || !isset($input['accion'])) {
        throw new Exception('La acción de seguimiento no es válida.');
    }

    $accion = $input['accion'];

    if ($accion === 'detener') {
        $modelo->detener($conexion, $idCobrador);
        http_response_code(200);
        echo json_encode(['message' => 'Seguimiento detenido.']);
        exit;
    }

    $latitud = filter_var($input['latitud'] ?? null, FILTER_VALIDATE_FLOAT);
    $longitud = filter_var($input['longitud'] ?? null, FILTER_VALIDATE_FLOAT);
    $precision = filter_var($input['precision'] ?? 0, FILTER_VALIDATE_FLOAT);

    if ($latitud === false || $longitud === false || $precision === false || $latitud < -90 || $latitud > 90 || $longitud < -180 || $longitud > 180 || $precision < 0) {
        throw new Exception('La ubicación recibida no es válida.');
    }

    if ($accion === 'iniciar') {
        $modelo->iniciar($conexion, $idCobrador, $latitud, $longitud, $precision);
    } elseif ($accion === 'actualizar') {
        $modelo->actualizar($conexion, $idCobrador, $latitud, $longitud, $precision);
    } else {
        throw new Exception('La acción de seguimiento no es válida.');
    }

    http_response_code(200);
    echo json_encode(['message' => 'Ubicación actualizada.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Ocurrió un error al guardar la ubicación.']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['message' => $e->getMessage()]);
}

?>
