<?php

// DEJA EL PEDIDO EN ESPERA HASTA QUE ALGUIEN REGISTRA UN PAGO O UNA VISITA Y AHÍ CONTESTA CON EL LISTADO AL DÍA.
// ASÍ EL CAMBIO APARECE EN EL MOMENTO EN LA PANTALLA DE ADMINISTRACIÓN, SIN QUE TENGA QUE PREGUNTAR A CADA RATO

require_once '../utils/sesion.php';
require_once '../utils/cambios.php';
require_once '../models/Socio.php';

const SEGUNDOS_DE_ESPERA = 20;

leerSesion();
exigirAdministrador();

header('Content-Type: application/json');
set_time_limit(SEGUNDOS_DE_ESPERA + 10);

// SIN BUFFER NI COMPRESIÓN, PARA QUE SALGA EN EL MOMENTO EL ESPACIO QUE SE MANDA MÁS ABAJO
if (function_exists('apache_setenv')) apache_setenv('no-gzip', '1');
while (ob_get_level() > 0) ob_end_clean();

$marcaConocida = $_GET['marca'] ?? '';
$marca = leerMarcaDeCambios();
$inicio = microtime(true);
$ultimoAviso = $inicio;

while ($marca === $marcaConocida && microtime(true) - $inicio < SEGUNDOS_DE_ESPERA) {
    usleep(100000);
    $marca = leerMarcaDeCambios();

    // UNA VEZ POR SEGUNDO MANDA UN ESPACIO: SI LA PERSONA YA SE FUE DE LA PANTALLA, PHP CORTA ACÁ Y NO QUEDA ESPERANDO PARA NADIE
    if (microtime(true) - $ultimoAviso >= 1) {
        echo ' ';
        flush();
        $ultimoAviso = microtime(true);
    }
}

// PASÓ EL TIEMPO SIN NOVEDADES: LA PANTALLA VUELVE A PEDIR
if ($marca === $marcaConocida) {
    echo json_encode(['marca' => $marca]);
    exit;
}

try {
    $socio = new SocioModel();

    echo json_encode([
        'marca'  => $marca,
        'socios' => $socio->getSociosCobranza(Conexion::getInstance()->getConexion())
    ]);
} catch (PDOException $e) {
    // SIN MARCA, LA PANTALLA SABE QUE FALLÓ Y PRUEBA DE NUEVO EN UNOS SEGUNDOS
    echo json_encode(['message' => 'No se pudo consultar la base de datos.']);
}

?>
