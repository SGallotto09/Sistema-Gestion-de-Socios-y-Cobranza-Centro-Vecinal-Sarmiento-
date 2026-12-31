<?php

require_once '../../BACKEND/tasks/validarSesionIniciada.php';
require_once 'componentes/recursos.php';
require_once '../../BACKEND/models/Socio.php';

$titulo = 'Socios dados de baja';
$seccion = 'bajas';
$estilos = ['menu.css', 'socios.css', 'responsive.css'];
$controladores = ['MenuController.js', 'SociosDadosDeBajaController.js'];

$datosIniciales = cargarDatosIniciales(fn($conexion) => (new SocioModel())->getSociosDadosDeBaja($conexion));

$conTema = true;

require 'componentes/cabecera.php';

?>
<body>
    <div class="contenedor-general">
        <?php require 'componentes/menu.php'; ?>

        <div class="contenedor-socios">
            <div class="header">
                <h1>Socios dados de baja</h1>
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
        </div>
    </div>

    <?php require 'componentes/modalError.php'; ?>
</body>
</html>
