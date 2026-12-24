<?php 

require_once '../../BACKEND/tasks/validarSesionIniciada.php'

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cobranza</title>
    <script>
        const tema = localStorage.getItem('tema') || 'light';
        document.documentElement.setAttribute('data-theme', tema);
    </script>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="../CSS/menu.css">
    <link rel="stylesheet" href="../CSS/cobranza.css">
    <link rel="stylesheet" href="../CSS/modalExitoYError.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script type="module" src="../JS/controllers/MenuController.js"></script>
    <script type="module" src="../JS/controllers/CobranzaController.js"></script>
    <script type="module" src="../JS/controllers/ModalExitoYErrorController.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="contenedor-general">
        <div class="menu">
            <div class="titulo-menu">
                <div class="imagen">
                    <img src="../Image/Logo Vecinal Barrio Sarmiento.png" alt="Logo Centro vecinal Sarmiento">
                </div>
                
                <span>Centro Vecinal Sarmiento</span>
            </div>

            <div class="contenedor-botones-menu">
                <div class="botones">
                    <button class="boton" id="btnIrAHome">
                        <div class="icono">
                            <i data-lucide="home"></i>
                        </div>
                        
                        <span>Inicio</span>
                    </button>

                    <button class="boton" id="btnIrASocios">
                        <div class="icono">
                            <i data-lucide="users"></i>
                        </div>
                        
                        <span>Socios</span>
                    </button>

                    <button class="boton activo" id="btnIrACobranza">
                        <div class="icono">
                            <i data-lucide="credit-card"></i>
                        </div>
                        
                        <span>Cobranza</span>
                    </button>

                    <button class="boton" id="btnIrAConfiguracion">
                        <div class="icono">
                            <i data-lucide="settings"></i>
                        </div>
                        
                        <span>Configuración</span>
                    </button>
                </div>
                
                <div class="boton-cerrar-sesion" id="btnCerrarSesion">
                    <button class="botonSesion">
                        <div class="icono">
                            <i data-lucide="log-out"></i>
                        </div>
                        
                        <span>Cerrar sesión</span>
                    </button>
                </div>
            </div>
        </div>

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

        <div class="contenedor-cobranza">
            <div class="header">
                <h2 id="h2BimestreActual"></h2>
                <div class="botonesHeader">
                    <button class="btnHeader" id="btnAbrirModalLinkAcceso">
                        <i data-lucide="link-2"></i>
                        <span><b>Generar link de acceso</b></span>
                    </button>
                    <button class="btnHeader" id="btnGenerarPlantillaImpresion">
                        <i data-lucide="printer"></i>
                        <span><b>Lista de cobranza</b></span>
                    </button>
                    <button class="btnHeader" id="btnAbrirSeguimiento">
                        <i data-lucide="map-pin"></i>
                        <span><b>Seguimiento</b></span>
                    </button>
                </div>
            </div>

            <div class="filtro-socios">
                <div class="input-socio">
                    <input type="text" placeholder="Buscar socio..." id="txtBuscarSocio"> 
                    <div id="btnBuscarSocio"><i data-lucide="search"></i></div>
                </div>
                
                <div class="select-filtro">
                    <h2>Filtrar:</h2>
                    <select id="selectFiltro">
                        <option disabled selected>Filtros</option>
                        <option>Pagados</option>
                        <option>No pagados</option>
                        <option>Visitados</option>
                        <option>No visitados</option>
                    </select>
                </div>
            </div>

            <div class="tabla-socios">
                <table>
                    <thead>
                        <tr>
                            <th>Nº Socio</th>
                            <th>Apellido</th>
                            <th>Nombre</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Estado de pago</th>
                            <th>Visita</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    
                    <tbody id="tbodySocios" class="cuerpo_tabla">
                        
                    </tbody>
                </table>
            </div>

            <div class="footer">
                <div class="texto-footer">
                    <h3 id="tituloCantiadSocios"></h3>
                </div>

                <div class="siguiente-pagina">
                    <button id="btnAnterior" class="btnPagina">
                        ‹
                    </button>

                    <div id="contenedorPaginas"></div>

                    <button id="btnSiguiente" class="btnPagina">
                        ›
                    </button>
                </div>
            </div>

            <section class="modal modal_historial_socio" id="modalHistorialCuotas">
                <div class="modal_content_historial_socio">
                    <div class="modal_header_historial_socio">
                        <div>
                            <h2 class="modal_title_header">Historial de cuotas</h2>
                            <p id="nombreHistorialSocio"></p>
                        </div>
                        <button class="modal_close boton_volver_historial" type="button">
                            <i data-lucide="arrow-left"></i>
                            Volver al listado
                        </button>
                    </div>

                    <div class="datos_historial_socio">
                        <div><span>N.º de socio</span><strong id="historialIdSocio"></strong></div>
                        <div><span>Apellido</span><strong id="historialApellidoSocio"></strong></div>
                        <div><span>Nombre</span><strong id="historialNombreSocio"></strong></div>
                        <div><span>DNI</span><strong id="historialDniSocio"></strong></div>
                        <div><span>Teléfono</span><strong id="historialTelefonoSocio"></strong></div>
                    </div>

                    <div class="resumen_historial_cuotas">
                        <div class="indicador_cuotas pagadas">
                            <span>Cuotas pagadas</span>
                            <strong id="cantidadCuotasPagadas">0</strong>
                        </div>
                        <div class="indicador_cuotas no-pagadas">
                            <span>Cuotas no pagadas</span>
                            <strong id="cantidadCuotasNoPagadas">0</strong>
                        </div>
                    </div>

                    <div class="filtros_historial_cuotas">
                        <button type="button" class="filtro_historial activo" data-filtro-cuotas="todas">Todas</button>
                        <button type="button" class="filtro_historial" data-filtro-cuotas="pagadas">Pagadas</button>
                        <button type="button" class="filtro_historial" data-filtro-cuotas="no-pagadas">No pagadas</button>
                    </div>

                    <div class="tabla_historial_cuotas">
                        <table>
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Vencimiento</th>
                                    <th>Estado</th>
                                    <th>Fecha de pago</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyHistorialCuotas"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="modal modal_seguimiento" id="modalSeguimiento">
                <div class="modal_content_seguimiento">
                    <div class="modal_header_seguimiento">
                        <div>
                            <h2 class="modal_title_header">Seguimiento de cobradores</h2>
                            <p id="estadoMapaSeguimiento">Consultando recorridas activas…</p>
                        </div>
                        <button type="button" class="modal_close boton_cerrar_seguimiento" aria-label="Cerrar">×</button>
                    </div>
                    <div class="contenido_seguimiento">
                        <aside id="listaSeguimientos" class="lista-seguimientos"></aside>
                        <div id="mapaSeguimiento" class="mapa-seguimiento" aria-label="Mapa con ubicación y recorrido de cobradores"></div>
                    </div>
                    <div class="footer_seguimiento">
                        <span>La ubicación se actualiza mientras el cobrador mantenga activo el seguimiento.</span>
                        <button type="button" class="modal_boton_cancelar boton_cerrar_seguimiento">Cerrar</button>
                    </div>
                </div>
            </section>

            <section class="modal modal_acciones_socio" id="modalAccionesSocio">
                <div class="modal_content_acciones">
                    <div class="content_titulo_acciones">
                        <div class="cerrar_modal">
                            <h2 class="modal_close">X</h2>
                        </div>
                        <div class="titulo_acciones">
                            <h4>¿Qué deseas hacer?</h4>
                            <p class="p_texto">Selecciona la acción que quieres realizar para este socio.</p>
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
                        <button class="content_registrar_pago" id="btnModalEstadoPago">
                            <div class="icono_accion">
                                <i data-lucide="circle-dollar-sign" class="icono_pago"></i>
                            </div>
                            <div class="titulo_accion">
                                <h4 class="p_texto_cobrador">Modificar estado de pago</h4>
                                <p>Cambia el estado de pago de la cuota del socio.</p>
                            </div>
                            <div class="footer_content_accion">
                                <i data-lucide="arrow-right" class="flecha_pago"></i>
                            </div>
                        </button>
                        
                        <button class="content_registrar_visita" id="btnModalVisita">
                            <div class="icono_accion">
                                <i data-lucide="house" class="icono_visita"></i>
                            </div>
                            <div class="titulo_accion">
                                <h4 class="p_texto_cobrador">Registrar visita</h4>
                                <p>Registra una nueva visita a este socio.</p>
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

            <section class="modal modal_editar_socio" id="modalEditarEstadoPagoSocio">
                <div class="modal_content_editar_socio">
                    <div class="modal_header_editar_socio">
                        <h2 class="modal_title_header">Editar estado de pago</h2>
                        <h2 class="modal_close">X</h2>
                    </div>

                    <div class="modal_datos_editar_socio">
                        <p class="modal_title tituloNombreSocio"></p>
                        <h2 class="dataSocio modal_title"></h2>
                    </div>

                    <div class="modal_body_editar_socio">
                        <div class="titulo_cuota">
                            <h4 id="txtNumeroCuota"></h4>
                        </div>
                        <div class="modal_estado_pago_editar_socio">
                            <h4>Estado de pago:</h4>
                            <div>
                                <input type="radio" name="estadoPago" class="modal_radio_editar_socio" value="pagado">
                                <span>Pagado</span>
                            </div>
                            
                            <div>
                                <input type="radio" name="estadoPago" class="modal_radio_editar_socio" value="noPagado">
                                <span>No pagado</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal_footer_editar_socio">
                        <button class="modal_boton_cancelar">Cancelar</button>
                        <button class="modal_boton_accion" id="btnGuardarCambios">Guardar</button>
                    </div>
                </div>
            </section>

            <section class="modal modal_generar_link_socio" id="modalLinkAcceso">
                <div class="modal_content_generar_link_socio">
                    <div class="modal_header_generar_link_socio">
                        <h2 class="modal_title_header">Generar enlace de acceso</h2>
                        <h2 class="modal_close">X</h2>
                    </div>

                    <div class="modal_data_generar_link_socio">
                        <p>El cobrador podrá acceder y actualizar el estado de pagos desde este enlace.</p>
                    </div>

                    <div class="modal_body_generar_link_socio">
                        <div class="modal_select_cobrador_generar_link_socio">
                            <h4 class="modal_title">Seleccionar cobrador:</h4>
                            <div class="modal_content_select_cobrador">
                                <div class="select_cobrador">
                                    <i data-lucide="user"></i>
                                    <select id="selectCobradores">
                                        <option value="">Seleccione un usuario</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal_tempo_generar_link_socio">
                            <h4 class="modal_title">El enlace caducará en:</h4>
                            <div class="modal_input_tempo_general_link_socio">
                                <select id="txtTempo">
                                    <option value="8">8 horas</option>
                                    <option value="12">12 horas</option>
                                    <option value="24">24 horas</option>  
                                </select>
                            </div>
                        </div>

                        <div class="modal_aviso_generar_link_socio">
                            <div class="modal_icono_aviso_generar_link_socio">
                                <i data-lucide="info"></i>
                            </div>
                            
                            <div class="modal_info_aviso_generar_link_socio">
                                <h4 class="p_texto">Importante: Este enlace será válido hasta la fecha de vencimiento indicada. Una vez vencido, deberá generarse un nuevo enlace para acceder.</h4>
                            </div>
                        </div>
                    </div>

                    <div class="modal_footer_generar_link_socio">
                        <button class="modal_boton_cancelar">Cancelar</button>
                        <button class="modal_boton_accion" id="btnGenerarLink">Generar link</button>
                    </div>
                </div>
            </section>

            <section class="modal_carga_link" id="modalCargaLink">
                <div class="modal_content_carga">
                    <div class="modal_header_carga">
                        <div class="icon_content_carga">
                            <i data-lucide="link-2"></i>
                        </div>
                    </div>
                    <div class="modal_body_carga">
                        <div class="title_carga">
                            <h2>Generando link de acceso...</h2>
                        </div>

                        <div class="subtitle_carga">
                            <p class="p_texto_cobrador">Estamos preparando un enlace seguro para el cobrador.</p>
                            <p class="p_texto_cobrador">Esto puede tardar unos segundos.</p>
                        </div>
                    </div>
                    <div class="modal_footer_carga">
                        <div class="content_barra_carga">
                            <div class="barra_carga">
                                <div class="progreso_carga"></div>
                            </div>
                        </div>

                        <div class="porcentaje_carga">
                            <span id="porcentajeCarga">0%</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="modal modal_link_generado" id="modalLinkGenerado">
                <div class="modal_content_link_generado">
                    <div class="modal_header_link_generado">
                        <div class="modal_icono_check_header">
                            <i data-lucide="circle-check-big" id="iconoCheck"></i>
                        </div>
                        <h2 class="modal_title_header">¡Enlace generado correctamente!</h2>
                        <h2 class="modal_close">X</h2>
                    </div>

                    <div class="modal_data_link_generado">
                        <p>El enlace de acceso se generó con éxito y está listo para compartir con el cobrador.</p>
                    </div>

                    <div class="modal_body_link_generado">
                        <div class="modal_body_link_generado_cobrador_asignado">
                            <div class="icono_info_cobrador">
                                <i data-lucide="user" class="icono_cobrador"></i>
                            </div>

                            <div class="info_cobrador">
                                <h4 class="modal_title">Cobrador asignado:</h4>
                                <p class="p_texto_cobrador" id="txtCobradorAsignado"><b></b></p>
                                <p class="p_texto" id="txtDNICobrador"></p>
                            </div>
                        </div>

                        <div class="modal_body_link_generado_resumen">
                            <div class="link_generado">
                                <div class="icono_link_generado">
                                    <i data-lucide="link" class="icono_link"></i>
                                </div>
                                
                                <div class="content_link_generado">
                                    <h4 class="modal_title">Enlace de acceso (único):</h4>
                                    <div class="modal_input_link_generado">
                                        <input type="text" id="txtToken" value="" readonly>

                                        <button id="btnCopiar">
                                            <i data-lucide="copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="valido_hasta">
                                <div class="icono_valido_hasta">
                                    <i data-lucide="clock" class="icono_valido"></i>
                                </div>
                                <div class="info_valido_hasta">
                                    <h4 class="modal_title">Válido hasta:</h4>
                                    <p class="p_texto" id="txtFechaVencimiento"></p>
                                </div>
                            </div>

                            <div class="duracion">
                                <div class="icono_duracion_link">
                                    <i data-lucide="shield" class="icono_duracion"></i>
                                </div>

                                <div class="info_duracion">
                                    <h4 class="modal_title">Duración:</h4>
                                    <p class="p_texto" id="txtDuracion"></p>
                                </div>
                            </div>
                        </div>

                        <div class="modal_body_link_generado_aviso">
                            <div class="icono_aviso_link_generado">
                                <i data-lucide="triangle-alert" class="icono_warning"></i>
                            </div>

                            <div class="aviso_link_generado">
                                <p class="p_texto">Compartí este enlace únicamente con el cobrador asignado.</p>
                                <p class="p_texto">Por seguridad, el link dejará de funcionar al vencer.</p>
                            </div>
                        </div>
                    </div>

                    <div class="modal_footer_link_generado">
                        <button class="modal_boton_cancelar">Cancelar</button>
                        <button class="modal_boton_accion" id="btnCopiarLink">Copiar link</button>
                    </div>
                </div>
            </section>

            <section id="modalExito" class="modal-exito">
                <div class="modal-exito-contenido">
                    <div class="icono-exito">
                        <i data-lucide="check"></i>
                    </div>

                    <h2 id="modalExitoTitulo">
                        Operación exitosa
                    </h2>

                    <p id="modalExitoMensaje">
                        La operación se realizó correctamente.
                    </p>

                    <button id="btnAceptarExito" class="btn-aceptar-exito">
                        Aceptar
                    </button>
                </div>
            </section>

            <section id="modalError" class="modal-error">
                <div class="modal-error-contenido">
                    <div class="icono-error">
                        <i data-lucide="x"></i>
                    </div>

                    <h2 id="modalErrorTitulo">
                        Ocurrió un error
                    </h2>

                    <p id="modalErrorMensaje">
                        No se pudo realizar la operación.
                    </p>

                    <button id="btnAceptarError" class="btn-aceptar-error">
                        Aceptar
                    </button>
                </div>
            </section>
        </div>
    </div>

    <script src="../JS/verificarPestania.js"></script>
</body>
</html>
