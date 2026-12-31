<?php

require_once '../../BACKEND/tasks/validarSesionIniciada.php';
require_once 'componentes/recursos.php';
require_once '../../BACKEND/models/Socio.php';

$datosIniciales = cargarDatosIniciales(fn($conexion) => (new SocioModel())->getSociosCobranza($conexion));

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de cobranza</title>

    <link rel="stylesheet" href="<?= recurso('CSS/plantillaImprecion.css') ?>">
    <script type="importmap"><?= json_encode(['imports' => modulosCompartidos()], JSON_UNESCAPED_SLASHES) ?></script>
    <script type="application/json" id="datosIniciales"><?= json_encode($datosIniciales, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
    <script type="module" blocking="render" src="<?= recurso('JS/controllers/PlantillaImprecionController.js') ?>"></script>
</head>

<body>
    <div class="contenedor">
        <div class="volver">
            <a href="cobranza.php" id="btnVolver">
                <span class="flecha">←</span>
                <span>Volver</span>
            </a>
        </div>

        <header class="encabezado">
            <h1>Centro Vecinal Sarmiento</h1>
            <h2>Lista de cobranza para el cobrador</h2>
            <p class="descripcion-lista">Incluye a los socios con la cuota del bimestre actual pendiente de pago. Está ordenada por barrio, calle y altura para facilitar la recorrida.</p>

            <div class="informacion">
                <span id="fecha"></span>
            </div>
        </header>

        <main>
            <table>
                <thead>
                    <tr>
                        <th>Nº Socio</th>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Barrio</th>
                        <th>Calle</th>
                        <th>Altura</th>
                    </tr>
                </thead>

                <tbody id="tablaSocios">
                    <!-- JavaScript agrega los socios -->
                </tbody>
            </table>
        </main>

        <div class="acciones">
            <button id="btnImprimir">Imprimir</button>
        </div>
    </div>
</body>

</html>
