<?php
// CABECERA QUE COMPARTEN LAS PANTALLAS. ANTES DE INCLUIRLA, CADA PÁGINA DEFINE:
//   $titulo          EL TEXTO DE LA PESTAÑA
//   $estilos         SUS HOJAS DE ESTILO
//   $controladores   SUS ARCHIVOS JS
//   $conTema         true SI RESPETA EL MODO CLARO U OSCURO ELEGIDO EN CONFIGURACIÓN
//   $datosIniciales  LOS DATOS QUE MUESTRA APENAS SE ABRE (OPCIONAL)
//
// PARA QUE LAS PANTALLAS ABRAN RÁPIDO:
//   modulepreload      LOS ARCHIVOS JS COMPARTIDOS SE PIDEN TODOS JUNTOS, Y DESDE EL LOGIN YA QUEDAN GUARDADOS PARA LAS DEMÁS.
//   blocking="render"  LA PANTALLA SE DIBUJA RECIÉN CUANDO TIENE LOS DATOS Y LOS ÍCONOS, ASÍ NUNCA SE VE VACÍA.
//                      EL LOGIN NO LO USA PORQUE NO TIENE DATOS QUE ESPERAR.

require_once __DIR__ . '/recursos.php';

$modulos = modulosCompartidos();
$esperar = isset($seccion) || isset($datosIniciales) ? 'blocking="render" ' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
<?php if ($conTema): ?>
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('tema') || 'light');
    </script>
<?php endif; ?>
<?php foreach (['style.css', ...$estilos, 'modalError.css'] as $estilo): ?>
    <link rel="stylesheet" href="<?= recurso("CSS/$estilo") ?>">
<?php endforeach; ?>
    <script type="importmap"><?= json_encode(['imports' => $modulos], JSON_UNESCAPED_SLASHES) ?></script>
<?php foreach ($modulos as $modulo): ?>
    <link rel="modulepreload" href="<?= $modulo ?>">
<?php endforeach; ?>
    <script type="application/json" id="datosIniciales"><?= json_encode($datosIniciales ?? null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
    <script src="<?= recurso('JS/iconos.js') ?>" defer></script>
<?php foreach ($controladores as $controlador): ?>
    <script type="module" <?= $esperar ?>src="<?= recurso("JS/controllers/$controlador") ?>"></script>
<?php endforeach; ?>
</head>
