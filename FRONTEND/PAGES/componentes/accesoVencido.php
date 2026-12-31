<?php
// LO QUE VE EL COBRADOR CUANDO SU LINK VENCIÓ, SE DESACTIVÓ O NO ES VÁLIDO
require_once __DIR__ . '/recursos.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link vencido</title>
    <link rel="stylesheet" href="<?= recurso('CSS/style.css') ?>">
    <link rel="stylesheet" href="<?= recurso('CSS/cobrador.css') ?>">
</head>
<body>
    <main class="acceso-vencido">
        <img src="<?= recurso('Image/logo.webp') ?>" alt="Logo Centro vecinal Sarmiento" width="500" height="500">
        <h1>Este link ya no funciona</h1>
        <p>Venció o no es válido. Pedile uno nuevo a administración para seguir con la recorrida.</p>
    </main>
</body>
</html>
