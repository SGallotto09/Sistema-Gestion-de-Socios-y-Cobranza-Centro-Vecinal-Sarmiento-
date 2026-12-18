<?php

session_start();

$method = $_SERVER['REQUEST_METHOD'];

$esAdministrador = isset($_SESSION['id']);

$esCobrador = isset($_SESSION['cobrador_autenticado']) &&
                $_SESSION['cobrador_autenticado'] === true &&
                isset($_SESSION['id_cobrador']);

if (!$esAdministrador && !$esCobrador) {
    http_response_code(401);
    echo json_encode([
        'message' => 'Usuario no autenticado.'
    ]);

    exit;
}

if ($method !== 'GET' && !$esAdministrador) {
    http_response_code(403);
    echo json_encode([
        'message' => 'No tiene permisos para realizar esta acción.'
    ]);

    exit;
}

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

require_once '../database/database.php';
require_once '../models/Socio.php';
require_once '../models/Cuota.php';
require_once __DIR__ . '/../utils/SocioValidaciones.php';

$cadenaConexion = Conexion::getInstance()->getConexion();

$idAdministrador = null;

if ($esAdministrador) {
    $idAdministrador = $_SESSION['id'];
}

$socio = new SocioModel();

try {
    match (($method)) {
        'GET'       => getSociosController($socio, $cadenaConexion),
        'POST'      => createSocioController($socio, $cadenaConexion, $input, $idAdministrador),
        'PUT'       => updateSocioCointroller($socio, $cadenaConexion, $input, $idAdministrador),
        'PATCH'     => reactivarSocioController($socio, $cadenaConexion, $input, $idAdministrador),
        'DELETE'    => deleteSocioController($socio, $cadenaConexion, $input, $idAdministrador),
        default     => throw new Exception('Método HTTP no permitido')
    };
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'message' => 'Error interno del servidor.'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'message' => $e->getMessage()
    ]);
}

function getSociosController($socio, $conexion) {
    $accion = $_GET['accion'] ?? null;

    $resultado = match ($accion) {
        'cantidadSocios'    => $socio->getCantidadSocios($conexion),
        'cobranza'          => $socio->getSociosCobranza($conexion),
        'bajas'             => $socio->getSociosDadosDeBaja($conexion),
        'filtro'            => $socio->getSociosFiltro($conexion, $_GET['parametro'] ?? ''),
        default             => $socio->getSocios($conexion)
    };

    http_response_code(200);
    echo json_encode($resultado);
}

function reactivarSocioController($_socio, $_conexion, $_input, $_idAdministrador) {
    if ($_idAdministrador === null) throw new Exception('El usuario no se encuentra autenticado.');

    $idSocio = validarId($_input);
    if (!$_socio->reactivarSocio($_conexion, $idSocio, $_idAdministrador)) {
        throw new Exception('No se pudo reactivar el socio. Puede que ya esté activo.');
    }

    http_response_code(200);
    echo json_encode(['message' => 'Socio reactivado correctamente.']);
}

function createSocioController($_socio, $_cadenaConexion, $_input, $_idAdministrador) {
    if ($_idAdministrador === null) throw new Exception('El usuario no se encuentra autenticado.');

    $datos = validarCampos($_input);

    $socioCreado = $_socio->createSocio($_cadenaConexion, $datos, $_idAdministrador);

    if (empty($socioCreado['idSocioCreado'])) throw new Exception('No se pudo crear el socio.');

    $cuota = new CuotaModel();
    $cuotaCreada = $cuota->createCuotaSocio($_cadenaConexion, $socioCreado['idSocioCreado'], $socioCreado['id_periodo']);

    if (!$cuotaCreada) throw new Exception('No se pudo crear la cuota.');

    http_response_code(201);
    echo json_encode([
        'message' => 'Socio y cuota creados correctamente.'
    ]);
}

function updateSocioCointroller($_socio, $_cadenaConexion, $_input, $_idAdministrador) {
    if ($_idAdministrador === null) throw new Exception('El usuario no se encuentra autenticado.');

    $idUpdate = validarId($_input);
    $datos = validarCampos($_input);

    $socioUpdated = $_socio->updateSocio($_cadenaConexion, $idUpdate, $datos, $_idAdministrador);

    if (!$socioUpdated) throw new Exception('No se pudo modificar el socio.');

    http_response_code(200);
    echo json_encode([
        'message' => 'Socio modificado correctamente.'
    ]);
}

function deleteSocioController($_socio, $_cadenaConexion, $_input, $_idAdministrador) {
    if ($_idAdministrador === null) throw new Exception('El usuario no se encuentra autenticado.');

    $idEliminar = validarId($_input);

    $socioEliminado = $_socio->deleteSocio($_cadenaConexion, $idEliminar, $_idAdministrador);

    if (!$socioEliminado) throw new Exception('No se elimino ningun socio.');

    http_response_code(200);
    echo json_encode([
        'message' => 'Socio dado de baja correctamente.'
    ]);
}

?>
