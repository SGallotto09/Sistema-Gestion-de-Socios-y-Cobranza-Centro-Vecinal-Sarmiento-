<?php

require_once __DIR__ . '/../utils/sesion.php';

leerSesion();

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

$tokenPestania = $input["tokenPestania"] ?? '';

$valida = esAdministrador() &&
            isset($_SESSION["token_pestania"]) &&
            is_string($tokenPestania) &&
            hash_equals($_SESSION["token_pestania"], $tokenPestania);

echo json_encode([
    "valida" => $valida
]);
