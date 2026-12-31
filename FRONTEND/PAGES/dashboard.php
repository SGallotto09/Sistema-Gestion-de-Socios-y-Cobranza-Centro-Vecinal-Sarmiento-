<?php

require_once '../../BACKEND/tasks/validarSesionIniciada.php';
require_once 'componentes/recursos.php';
require_once '../../BACKEND/models/Socio.php';
require_once '../../BACKEND/models/Pago.php';
require_once '../../BACKEND/models/Visita.php';

$titulo = 'Inicio';
$seccion = 'inicio';
$estilos = ['menu.css', 'dashboard.css', 'responsive.css'];
$controladores = ['MenuController.js', 'DashboardController.js'];

$datosIniciales = cargarDatosIniciales(fn($conexion) => [
    'socios'     => (new SocioModel())->getCantidadSocios($conexion),
    'pagaron'    => (new PagoModel())->getCantidadDePagos($conexion),
    'visitados'  => (new VisitaModel())->getTotalVisitasSocios($conexion),
    'pendientes' => (new CuotaModel())->getCuotasSinPagar($conexion),
]);

$conTema = true;

require 'componentes/cabecera.php';

?>
<body>
    <div class="contenedor-general">
        <?php require 'componentes/menu.php'; ?>

        <div class="contenedor-dashboard">
            <div class="header">
                <div class="titulo-pagina">
                    <h1>Dashboard</h1>
                </div>

                <div class="rol-usuario">
                    <span><b id="spanNombreUsuario"></b></span>
                    <i data-lucide="circle-user"></i>
                </div>
            </div>

            <div class="bimestre-actual">
                <div class="dato-bimestre">
                    <p>Bimestre actual</p>
                    <div>
                        <span><b id="h2BimestreActual"></b></span>
                        <i data-lucide="calendar-days"></i>
                    </div>
                </div>
            </div>

            <div class="datos-socios">
                <div class="total-socios">
                    <i data-lucide="users" class="iconoDato"></i>
                    <h2 id="h2TotalSocios"></h2>
                    <div class="contenedor-parrafos">
                        <p><b>Total de socios</b></p>
                        <p><b>Activos</b></p>
                    </div>
                </div>

                <div class="pagaron-bimestre">
                    <i data-lucide="circle-dollar-sign" class="iconoDato cobrados"></i>
                    <h2 id="h2PagaronBimestre"></h2>
                    <div class="contenedor-parrafos">
                        <p><b>Pagaron el bimestre</b></p>
                        <p><b id="pagaronBimestre"></b></p>
                    </div>
                </div>

                <div class="socios-visitados">
                    <i data-lucide="user" class="iconoDato"></i>
                    <h2 id="h2SociosVisitados"></h2>
                    <div class="contenedor-parrafos">
                        <p><b>Socios visitados</b></p>
                        <p><b id="sociosVisitados"></b></p>
                    </div>
                </div>

                <div class="pendientes-pago">
                    <i data-lucide="circle-x" class="iconoDato pendiente"></i>
                    <h2 id="h2PendientesPago"></h2>
                    <div class="contenedor-parrafos">
                        <p><b>Pendientes de pago</b></p>
                        <p><b id="pendientesDePago"></b></p>
                    </div>
                </div>
            </div>

            <div class="progreso-acceso">
                <div class="progreso">
                    <div class="titulo">
                        <b>Progreso de cobranza</b>
                    </div>

                    <div class="barra">
                        <div class="barra-completa" id="barraCompleta"></div>
                    </div>

                    <span id="txtPorcentajeBarra"><b></b></span>

                    <p><b id="parrafoBarra"></b></p>
                </div>

                <div class="acceso">
                    <div class="titulo">
                        <b>Accesos rápidos</b>
                    </div>

                    <div class="boton-nuevoSocio">
                        <button id="btnNuevoSocioDashboard">
                            <i data-lucide="plus"></i>
                            <span><b>Nuevo socio</b></span>
                        </button>
                    </div>

                    <div class="boton-cobranza">
                        <button id="btnCobranzaDashboard">
                            <i data-lucide="credit-card"></i>
                            <span><b>Ir a cobranza</b></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require 'componentes/modalError.php'; ?>
</body>
</html>
