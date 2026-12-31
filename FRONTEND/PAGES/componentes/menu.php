<?php
// MENÚ LATERAL Y MODAL PARA CERRAR SESIÓN. EN $seccion CADA PÁGINA INDICA CUÁL ES SU BOTÓN.
// EN PANTALLAS CHICAS EL MENÚ SE ESCONDE Y SE ABRE DESDE LA BARRA DE ARRIBA
$secciones = [
    'inicio'        => ['dashboard.php',         'house',        'Inicio'],
    'socios'        => ['socios.php',            'users',        'Socios'],
    'bajas'         => ['sociosDadosDeBaja.php', 'user-round-x', 'Dados de baja'],
    'cobranza'      => ['cobranza.php',          'credit-card',  'Cobranza'],
    'configuracion' => ['configuracion.php',     'settings',     'Configuración'],
];
?>
<header class="barra-superior">
    <button type="button" id="btnAbrirMenu" aria-label="Abrir menú" aria-controls="menuLateral" aria-expanded="false">
        <i data-lucide="menu"></i>
    </button>

    <span>Centro Vecinal Sarmiento</span>
</header>

<div class="fondo-menu" id="fondoMenu"></div>

<nav class="menu" id="menuLateral">
    <div class="titulo-menu">
        <div class="imagen">
            <img src="<?= recurso('Image/logo.webp') ?>" alt="Logo Centro vecinal Sarmiento" width="500" height="500">
        </div>

        <span>Centro Vecinal Sarmiento</span>
    </div>

    <div class="contenedor-botones-menu">
        <div class="botones">
<?php foreach ($secciones as $clave => [$pagina, $icono, $texto]): ?>
            <button type="button" class="boton<?= $clave === $seccion ? ' activo' : '' ?>" data-pagina="<?= $pagina ?>">
                <div class="icono">
                    <i data-lucide="<?= $icono ?>"></i>
                </div>

                <span><?= $texto ?></span>
            </button>
<?php endforeach; ?>
        </div>

        <div class="boton-cerrar-sesion">
            <button type="button" class="botonSesion" id="btnCerrarSesion">
                <div class="icono">
                    <i data-lucide="log-out"></i>
                </div>

                <span>Cerrar sesión</span>
            </button>
        </div>
    </div>
</nav>

<section class="modal modal_cerrar_sesion" id="modalCerrarSesion">
    <div class="modal_content_cerrar_sesion">
        <div class="modal_header_cerrar_sesion">
            <h2 class="modal_title_header">Cerrar sesión</h2>
            <h2 class="modal_close">X</h2>
        </div>

        <div class="modal_body_cerrar_sesion">
            <div><i data-lucide="log-out"></i></div>
            <h3>¿Estás seguro que deseas cerrar sesión de tu cuenta?</h3>
        </div>

        <div class="modal_footer_cerrar_sesion">
            <button class="modal_boton_cancelar">Cancelar</button>
            <button class="modal_boton_accion" id="btnCerrarSesionModal">Cerrar sesión</button>
        </div>
    </div>
</section>

<script src="<?= recurso('JS/verificarPestania.js') ?>" defer></script>
