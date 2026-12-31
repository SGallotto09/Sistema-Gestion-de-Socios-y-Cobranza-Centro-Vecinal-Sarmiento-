<?php

require_once '../../BACKEND/tasks/validarSesionCobrador.php';
require_once '../../BACKEND/models/Socio.php';

$titulo = 'Cobranza - Cobrador';
$estilos = ['menu.css', 'cobrador.css', 'cobranza.css'];
$controladores = ['CobradorController.js'];
$conTema = false;

require_once 'componentes/recursos.php';

$datosIniciales = cargarDatosIniciales(fn($conexion) => (new SocioModel())->getSociosCobranza($conexion));

require 'componentes/cabecera.php';

?>
<body>
    <main class="contenedor-cobrador">
        <header class="header-cobrador">
            <div class="titulo-header">
                <span class="texto-secundario">Cobranza</span>
                <h1 id="h2BimestreActual"></h1>
            </div>

            <div class="icono-usuario">
                <i data-lucide="circle-user"></i>
            </div>
        </header>

        <section class="panel-seguimiento-cobrador" aria-live="polite">
            <div>
                <strong>Seguimiento de recorrida</strong>
                <p id="estadoSeguimiento">Seguimiento detenido</p>
                <small>Al iniciar, administración verá tu ubicación y recorrido hasta que lo detengas.</small>
            </div>
            <button id="btnSeguimiento" type="button">Iniciar seguimiento</button>
        </section>

        <section class="buscador">
            <div class="contenedor-input">
                <i data-lucide="search"></i>

                <input type="text" id="txtBuscarSocio" placeholder="Buscar socio...">
            </div>
        </section>

        <div class="informacion-listado">
            <span id="txtCantidadSocios"></span>
        </div>

        <section class="lista-socios" id="listaSocios"></section>

        <section class="modal modal_acciones_socio" id="modalAccionesSocio">
            <div class="modal_content_acciones">
                <div class="content_titulo_acciones">
                    <div class="cerrar_modal">
                        <h2 class="modal_close">X</h2>
                    </div>
                    <div class="titulo_acciones">
                        <h4>¿Qué deseas hacer?</h4>
                        <p class="p_texto">Seleccione una acción.</p>
                    </div>
                </div>

                <div class="datos_socio_acciones">
                    <div class="icono_socio_accion">
                        <i data-lucide="user"></i>
                    </div>
                    
                    <div class="data_socio_accion">
                        <p class="p_texto_cobrador tituloNombreSocio"></p>
                        <h4 class="dataSocio modal_title"></h4>
                        <p class="dataSocioDniTelefono p_texto"></p>
                    </div>

                    <div class="contador_visitas">
                        <i data-lucide="chart-no-axes-column-increasing"></i>
                        <p class="p_texto">Visitas registradas</p>
                        <h4 id="txtContadorVisitas"></h4>
                    </div>
                </div>

                <div class="acciones">
                    <button class="content_registrar_pago" id="btnModalPago">
                        <div class="titulo_accion">
                            <h4 class="p_texto_cobrador" id="tituloAccionPago"></h4>
                            <p class="p_texto" id="detalleAccionPago"></p>
                        </div>
                        <div class="footer_content_accion">
                            <i data-lucide="arrow-right" class="flecha_pago"></i>
                        </div>
                    </button>
                    
                    <button class="content_registrar_visita" id="btnModalVisita">
                        <div class="titulo_accion">
                            <h4 class="p_texto_cobrador">Registrar visita</h4>
                            <p class="p_texto">Registra una nueva visita a este socio.</p>
                        </div>
                        <div class="footer_content_accion">
                            <i data-lucide="arrow-right" class="flecha_visita"></i>
                        </div>
                    </button>
                </div>

                <div class="footer_acciones">
                    <button class="modal_boton_cancelar">Cancelar</button>
                </div>
            </div>
        </section>

        <section class="modal modal_registro_visita" id="modalRegistrarVisita">
            <div class="modal_content_registro_visita">
                <div class="header_registro_visita">
                    <div class="cerrar_modal">
                        <h2 class="modal_close">X</h2>
                    </div>
                    <div class="titulo_registro_visitas">
                        <h4>Confirmar visita</h4>
                        <p class="p_texto">Se registrará una nueva visita al siguiente socio.</p>
                    </div>
                </div>

                <div class="body_registro_visita">
                    <div class="icono_socio_accion">
                        <i data-lucide="user"></i>
                    </div>
                    
                    <div class="data_socio_accion_modal2">
                        <p class="p_texto_cobrador tituloNombreSocio"></p>
                        <h4 class="dataSocio modal_title"></h4>
                        <p class="dataSocioDniTelefono p_texto"></p>
                    </div>
                </div>

                <div class="footer_registro_visita">
                    <button class="modal_boton_cancelar">Cancelar</button>
                    <button class="modal_boton_accion" id="btnRegistrarVisita">Registrar visita</button>
                </div>
            </div>
        </section>

        <section class="modal modal_registro_visita" id="modalRegistrarPago">
            <div class="modal_content_registro_visita">
                <div class="header_registro_visita">
                    <div class="cerrar_modal">
                        <h2 class="modal_close">X</h2>
                    </div>
                    <div class="titulo_registro_visitas">
                        <h4>Confirmar pago</h4>
                        <p class="p_texto">Se registrará el pago de la cuota actual de este socio.</p>
                    </div>
                </div>

                <div class="body_registro_visita">
                    <div class="icono_socio_accion">
                        <i data-lucide="user"></i>
                    </div>
                    
                    <div class="data_socio_accion_modal2">
                        <p class="p_texto_cobrador tituloNombreSocio"></p>
                        <h4 class="dataSocio modal_title"></h4>
                        <p class="dataSocioDniTelefono p_texto"></p>
                    </div>
                </div>

                <div class="footer_registro_visita">
                    <button class="modal_boton_cancelar">Cancelar</button>
                    <button class="modal_boton_accion" id="btnRegistrarPago">Registrar pago</button>
                </div>
            </div>
        </section>
    </main>

    <?php require 'componentes/modalError.php'; ?>
</body>
</html>
