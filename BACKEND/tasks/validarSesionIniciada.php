<?php

require_once __DIR__ . '/../utils/sesion.php';

leerSesion();

if (!esAdministrador()) {
    header('Location: login.php');
    exit;
}

?>
