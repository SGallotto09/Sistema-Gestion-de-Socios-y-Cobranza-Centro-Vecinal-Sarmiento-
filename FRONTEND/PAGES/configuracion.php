<?php

require_once '../../BACKEND/tasks/validarSesionIniciada.php';
$titulo = 'Configuración';
$seccion = 'configuracion';
$estilos = ['menu.css', 'configuracion.css', 'responsive.css'];
$controladores = ['MenuController.js', 'ConfiguracionController.js'];

$conTema = true;

require 'componentes/cabecera.php';

?>
<body>
    <div class="contenedor-general">
        <?php require 'componentes/menu.php'; ?>

        <div class="contenedor-configuracion">
            <div class="header">
                <div class="titulo_header">
                    <h2 class="title_header">Configuración</h2>
                    <p class="parrafo_header">Gestioná las opciones y las preferencias de la aplicación.</p>
                </div>

                <div class="boton_header">
                    <button id="btnGuardarCambios">
                        <i data-lucide="save"></i>
                        Guardar cambios
                    </button>
                </div>
            </div>

            <div class="body">
                <div class="apariencia">
                    <div class="header_apariencia">
                        <h2 class="title">Apariencia</h2>
                        <p class="parrafo_header">Personalizá el aspecto visual de la aplicación.</p>
                    </div>

                    <div class="data_apariencia">
                        <h2 class="title">Tema de la aplicación</h2>
                        <p class="parrafo_header">Elegí entre el modo claro o el modo oscuro</p>
                    </div>

                    <div class="contenedores_tema_apariencia">
                        <input type="radio" id="claro" name="tema" checked>

                        <label for="claro" class="tema_card" id="temaClaro">
                            <img src="<?= recurso('Image/temaClaro.webp') ?>" alt="Fondo claro">

                            <div class="footer_tema">
                                <span><b>Claro</b></span>

                                <div class="radio">
                                    ✓
                                </div>
                            </div>
                        </label>

                        <input type="radio" id="oscuro" name="tema">

                        <label for="oscuro" class="tema_card" id="temaOscuro">
                            <img src="<?= recurso('Image/temaOscuro.webp') ?>" alt="Fondo oscuro">

                            <div class="footer_tema">
                                <span><b>Oscuro</b></span>

                                <div class="radio">
                                    ✓
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="informacion">
                    <div class="header_informacion">
                        <h2 class="title">Información del sistema</h2>
                        <p class="parrafo_header">Detalles generales de tu aplicación.</p>
                    </div>

                    <div class="body_informacion">
                        <table>
                            <tr>
                                <td>
                                    <p><b>Nombre del sistema:</b></p>
                                    <p>Centro Vecinal Sarmiento - Sistema de Socios</p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <p><b>Versión:</b></p>
                                    <p>1.0.0</p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <p><b>Entorno:</b></p>
                                    <p>En desarrollo</p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <p><b>Última actualización:</b></p>
                                    <p>08/10/2026 15:50 hs</p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <p><b>Desarrollado por:</b></p>
                                    <p>Gonzalo Castillo y Santiago Gallotto (UTN)</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require 'componentes/modalError.php'; ?>
</body>
</html>
