<?php

header('Content-Type: application/json');

require_once '../utils/sesion.php';
require_once '../models/Login.php';

$cadenaConexion = Conexion::getInstance()->getConexion();

$method = $_SERVER['REQUEST_METHOD'];

// ESTA LINEA ME LEE EL CUERPO DE LA REQUEST CONVIRTIENDOLA A FOTMATO PHP 
$input = json_decode(file_get_contents('php://input'), true);

try {
    match($method) {
        'POST'      => userLoged($cadenaConexion, $input['usuario'] ?? '', $input['contrasenia'] ?? ''),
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


function userLoged($_cadenaConexion, $_usuario, $_contrasenia) {
    if (!is_string($_usuario) || !is_string($_contrasenia)) {
        throw new Exception('Los datos ingresados no son válidos.');
    }

    $usuario = $_usuario;
    $contrasenia = $_contrasenia;

    if ($usuario === '') throw new Exception('El usuario es obligatorio.');
    if (!preg_match('/^[A-Za-z0-9._-]{1,50}$/', $usuario)) {
        throw new Exception('El usuario contiene caracteres no permitidos.');
    }
    if ($contrasenia === '') throw new Exception('La contraseña es obligatoria.');
    if (strlen($contrasenia) > 1024) throw new Exception('La contraseña no es válida.');

    $login = new LoginModel();
    $logueado = $login->validarUsuario($_cadenaConexion, $usuario, $contrasenia);

    if (!$logueado) throw new Exception('No se pudo iniciar sesión. Credenciales incorrectas.');
    if ($logueado['rol'] !== 'Administrador') responderError(403, 'Los cobradores entran con el link que les envía administración.');

    session_start();
    session_regenerate_id(true);

    $_SESSION['id'] = $logueado['id'];
    $_SESSION['rol'] = $logueado['rol'];
    $_SESSION["token_pestania"] = bin2hex(random_bytes(32));

    http_response_code(200);
    echo json_encode([
        'message'           => 'Hola',
        'usuarioEncontrado' => $logueado,
        'token'             => $_SESSION['token_pestania']
    ]);
}

?>
