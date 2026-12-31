<?php

require_once '../../BACKEND/tasks/validarSesionIniciada.php';
require_once 'componentes/recursos.php';
require_once '../../BACKEND/models/Socio.php';

$titulo = 'Socios';
$seccion = 'socios';
$estilos = ['menu.css', 'socios.css', 'responsive.css'];
$controladores = ['MenuController.js', 'SociosController.js'];

$datosIniciales = cargarDatosIniciales(fn($conexion) => (new SocioModel())->getSocios($conexion));

$conTema = true;

require 'componentes/cabecera.php';

?>
<body>
    <div class="contenedor-general">
        <?php require 'componentes/menu.php'; ?>

        <div class="contenedor-socios">
            <div class="header">
                <h1>Socios</h1>
                <button id="btnNuevoSocio">
                    <i data-lucide="plus"></i>
                    <span><b>Nuevo socio</b></span>
                </button>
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
                        <option>Todos</option>
                        <option value="Numero socio">Número de socio</option>
                        <option>DNI</option>
                        <option>Barrio</option>
                        <option>Calle</option>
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
                            <th>Barrio</th>
                            <th>Calle</th>
                            <th>Altura</th>
                            <th>Periodo</th>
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

            <section class="modal modal_alta_socio" id="modalAltaSocio">
                <div class="modal_content_alta_socio">
                    <div class="modal_header_alta_socio">
                        <h2 class="modal_title_header">Nuevo socio</h2>
                        <h2 class="modal_close">X</h2>
                    </div>

                    <div class="modal_data_alta_socio">
                        <p>Complete los siguientes campos requeridos para poder dar de alta un nuevo socio.</p>
                    </div>

                    <div class="modal_body_alta_socio">
                        <div class="numero_socio">
                            <h3 class="modal_title">NºSocio:</h3>
                            <input class="input_form_alta_socio" type="text" disabled placeholder="Se genera automáticamente" id="txtIdSocioAlta">
                        </div>

                        <div class="apellido_socio">
                            <h3 class="modal_title">Apellido:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese el apellido" id="txtApellidoSocioAlta">
                        </div>

                        <div class="nombre_socio">
                            <h3 class="modal_title">Nombre:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese el nombre" id="txtNombreSocioAlta">
                        </div>

                        <div class="dni_socio">
                            <h3 class="modal_title">DNI:</h3>
                            <input class="input_form_alta_socio" type="text" inputmode="numeric" placeholder="Ingrese el DNI" id="txtDniSocioAlta">
                        </div>

                        <div class="telefono_socio">
                            <h3 class="modal_title">Teléfono:</h3>
                            <input class="input_form_alta_socio" type="tel" placeholder="Ingrese el teléfono" id="txtTelefonoSocioAlta">
                        </div>

                        <div class="barrio_socio">
                            <h3 class="modal_title">Barrio:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese el barrio" id="txtBarrioSocioAlta">
                        </div>

                        <div class="calle_socio">
                            <h3 class="modal_title">Calle:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese la calle" id="txtCalleSocioAlta">
                        </div>

                        <div class="altura_socio">
                            <h3 class="modal_title">Altura:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Número o S/N" id="txtAlturaSocioAlta">
                        </div>

                        <div class="periodo_socio">
                            <h3 class="modal_title">Periodo:</h3>
                            <input class="input_form_alta_socio" type="text" disabled placeholder="Bimestral" id="txtPeriodoSocio">
                        </div>
                    </div>

                    <div class="modal_footer_alta_socio">
                        <button class="modal_boton_cancelar">Cancelar</button>
                        <button class="modal_boton_accion" id="btnDarDeAltaSocio">
                            <i data-lucide="user-round-plus"></i>
                            Guardar socio
                        </button>
                    </div>
                </div>
            </section>

            <section class="modal modal_alta_socio" id="modalEditarSocio">
                <div class="modal_content_alta_socio">
                    <div class="modal_header_alta_socio">
                        <h2 class="modal_title_header">Editar socio</h2>
                        <h2 class="modal_close">X</h2>
                    </div>

                    <div class="modal_data_alta_socio">
                        <p>Actualice los datos del socio modificando los campos que sean necesarios.</p>
                    </div>

                    <div class="modal_body_alta_socio">
                        <div class="numero_socio">
                            <h3 class="modal_title">NºSocio:</h3>
                            <input class="input_form_alta_socio" type="text" id="txtIdSocioEditar" disabled>
                        </div>

                        <div class="apellido_socio">
                            <h3 class="modal_title">Apellido:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese el apellido" id="txtApellidoSocioEditar">
                        </div>

                        <div class="nombre_socio">
                            <h3 class="modal_title">Nombre:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese el nombre" id="txtNombreSocioEditar">
                        </div>

                        <div class="dni_socio">
                            <h3 class="modal_title">DNI:</h3>
                            <input class="input_form_alta_socio" type="text" inputmode="numeric" placeholder="Ingrese el DNI" id="txtDniSocioEditar">
                        </div>

                        <div class="telefono_socio">
                            <h3 class="modal_title">Teléfono:</h3>
                            <input class="input_form_alta_socio" type="tel" placeholder="Ingrese el teléfono" id="txtTelefonoSocioEditar">
                        </div>

                        <div class="barrio_socio">
                            <h3 class="modal_title">Barrio:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese el barrio" id="txtBarrioSocioEditar">
                        </div>

                        <div class="calle_socio">
                            <h3 class="modal_title">Calle:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Ingrese la calle" id="txtCalleSocioEditar">
                        </div>

                        <div class="altura_socio">
                            <h3 class="modal_title">Altura:</h3>
                            <input class="input_form_alta_socio" type="text" placeholder="Número o S/N" id="txtAlturaSocioEditar">
                        </div>

                        <div class="periodo_socio">
                            <h3 class="modal_title">Periodo:</h3>
                            <input class="input_form_alta_socio" type="text" disabled id="txtPeriodoSocioEditar">
                        </div>
                    </div>

                    <div class="modal_footer_alta_socio">
                        <button class="modal_boton_cancelar">Cancelar</button>
                        <button class="modal_boton_accion" id="btnEditarSocio">
                            <i data-lucide="pencil"></i>
                            Editar socio
                        </button>
                    </div>
                </div>
            </section>

            <section class="modal modal_eliminar_socio" id="modalEliminarSocio">
                <div class="modal_content_eliminar_socio">
                    <div class="modal_header_eliminar_socio">
                        <h2 class="modal_title_header">Dar de baja socio</h2>
                        <h2 class="modal_close">X</h2>
                    </div>

                    <div class="modal_body_eliminar_socio">
                        <i data-lucide="trash-2"></i>
                        <h3 class="modal_title">¿Estás seguro que quieres dar de baja a este socio?</h3>
                        <div class="socio_a_eliminar">
                            <strong id="nombreSocioEliminar"></strong>
                            <span id="dniSocioEliminar"></span>
                        </div>
                    </div>

                    <div class="modal_footer_eliminar_socio">
                        <button class="modal_boton_cancelar">Cancelar</button>
                        <button class="modal_boton_eliminar" id="btnEliminarSocio">Dar de baja</button>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <?php require 'componentes/modalError.php'; ?>
</body>
</html>
