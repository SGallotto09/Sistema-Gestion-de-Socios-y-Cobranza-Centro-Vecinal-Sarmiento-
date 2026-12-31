<?php

require_once __DIR__ . '/../utils/sesion.php';

leerSesion();

if (!esCobrador()) {
    http_response_code(403);
    require __DIR__ . '/../../FRONTEND/PAGES/componentes/accesoVencido.php';
    exit;
}

?>
