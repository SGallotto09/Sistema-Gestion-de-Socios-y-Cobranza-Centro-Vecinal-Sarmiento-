<?php

require_once '../utils/sesion.php';
require_once '../utils/cambios.php';
require_once '../models/Socio.php';
require_once '../models/Cuota.php';
require_once __DIR__ . '/../utils/SocioValidaciones.php';

leerSesion();

$method = $_SERVER['REQUEST_METHOD'];
$accion = $_GET['accion'] ?? null;

// EL COBRADOR SOLO PUEDE VER EL LISTADO DE COBRANZA. TODO LO DEMÁS ES DE ADMINISTRACIÓN
if ($method === 'GET' && $accion === 'cobranza') {
    exigirAdministradorOCobrador();
} else {
    $idAdministrador = exigirAdministrador();
}

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

$cadenaConexion = Conexion::getInstance()->getConexion();

$socio = new SocioModel();

try {
    match (($method)) {
        'GET'       => getSociosController($socio, $cadenaConexion, $accion),
        'POST'      => createSocioController($socio, $cadenaConexion, $input, $idAdministrador),
        'PUT'       => updateSocioCointroller($socio, $cadenaConexion, $input, $idAdministrador),
        'PATCH'     => reactivarSocioController($socio, $cadenaConexion, $input, $idAdministrador),
        'DELETE'    => deleteSocioController($socio, $cadenaConexion, $input, $idAdministrador),
        default     => throw new Exception('Método HTTP no permitido')
    };

    if ($method !== 'GET') avisarCambio();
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

function getSociosController($socio, $conexion, $accion) {
    $resultado = match ($accion) {
        'cobranza'          => $socio->getSociosCobranza($conexion),
        'bajas'             => $socio->getSociosDadosDeBaja($conexion),
        'filtro'            => $socio->getSociosFiltro($conexion, $_GET['parametro'] ?? ''),
        default             => $socio->getSocios($conexion)
    };

    http_response_code(200);
    echo json_encode($resultado);
}

function reactivarSocioController($_socio, $_conexion, $_input, $_idAdministrador) {
    $idSocio = validarId($_input);
    if (!$_socio->reactivarSocio($_conexion, $idSocio, $_idAdministrador)) {
        throw new Exception('No se pudo reactivar el socio. Puede que ya esté activo.');
    }

    http_response_code(200);
    echo json_encode(['message' => 'Socio reactivado correctamente.']);
}

function validarDniDisponible($_socio, $_cadenaConexion, $_dni, $_idSocio = 0) {
    $existente = $_socio->getSocioByDni($_cadenaConexion, $_dni, $_idSocio);

    if (!$existente) return;

    $quien = "N.º {$existente['id']}, {$existente['apellido']} {$existente['nombre']}";

    if (!$existente['activo']) {
        throw new Exception("Ese DNI es de un socio dado de baja ($quien). Podés reactivarlo desde \"Dados de baja\", en el menú.");
    }

    throw new Exception("Ya hay un socio con ese DNI ($quien).");
}

function createSocioController($_socio, $_cadenaConexion, $_input, $_idAdministrador) {
    $datos = validarCampos($_input);
    validarDniDisponible($_socio, $_cadenaConexion, $datos['dni']);

    $socioCreado = $_socio->createSocio($_cadenaConexion, $datos, $_idAdministrador);

    if (empty($socioCreado['idSocioCreado'])) throw new Exception('No se pudo crear el socio.');

    $cuota = new CuotaModel();
    $cuotaCreada = $cuota->createCuotaSocio($_cadenaConexion, $socioCreado['idSocioCreado'], $socioCreado['id_periodo']);

    if (!$cuotaCreada) throw new Exception('No se pudo crear la cuota.');

    http_response_code(201);
    echo json_encode([
        'message' => 'Socio y cuota creados correctamente.',
        'socio'   => $_socio->getSocioDelListado($_cadenaConexion, $socioCreado['idSocioCreado'])
    ]);
}

function updateSocioCointroller($_socio, $_cadenaConexion, $_input, $_idAdministrador) {
    $idUpdate = validarId($_input);
    $datos = validarCampos($_input);

    $socioActual = $_socio->getSocioById($_cadenaConexion, $idUpdate);
    if (!$socioActual) throw new Exception('El socio no existe.');

    // SOLO SE CONTROLA SI EL DNI CAMBIÓ, ASÍ SE PUEDEN SEGUIR EDITANDO LOS REPETIDOS QUE YA ESTABAN CARGADOS
    if ($socioActual['dni'] !== $datos['dni']) {
        validarDniDisponible($_socio, $_cadenaConexion, $datos['dni'], $idUpdate);
    }

    $_socio->updateSocio($_cadenaConexion, $idUpdate, $datos, $_idAdministrador);

    http_response_code(200);
    echo json_encode([
        'message' => 'Socio modificado correctamente.',
        'socio'   => $_socio->getSocioDelListado($_cadenaConexion, $idUpdate)
    ]);
}

function deleteSocioController($_socio, $_cadenaConexion, $_input, $_idAdministrador) {
    $idEliminar = validarId($_input);

    $socioEliminado = $_socio->deleteSocio($_cadenaConexion, $idEliminar, $_idAdministrador);

    if (!$socioEliminado) throw new Exception('No se eliminó ningún socio.');

    http_response_code(200);
    echo json_encode([
        'message' => 'Socio dado de baja correctamente.'
    ]);
}

?>
