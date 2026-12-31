import { leerDatosIniciales } from "../utils/datosIniciales.js";
import { obtenerBimestreActual } from "../utils/fechas.js";

iniciarDashboard();

function iniciarDashboard() {
    // VARIABLES

    // ELEMENTOS DEL DOM
    const btnIrASocios = document.getElementById('btnNuevoSocioDashboard');
    const btnIrACobranza = document.getElementById('btnCobranzaDashboard');

    const spanNombreUsuario = document.getElementById('spanNombreUsuario');
    const h2BimestreActual = document.getElementById('h2BimestreActual');
    const h2TotalSocios = document.getElementById('h2TotalSocios');
    const h2PagaronBimestre = document.getElementById('h2PagaronBimestre');
    const pagaronBimestre = document.getElementById('pagaronBimestre');
    const h2PendientesPago = document.getElementById('h2PendientesPago');
    const pendientesDePago = document.getElementById('pendientesDePago');
    const h2SociosVisitados = document.getElementById('h2SociosVisitados');
    const sociosVisitados = document.getElementById('sociosVisitados');

    const barraCompleta = document.getElementById('barraCompleta');
    const txtPorcentajeBarra = document.getElementById('txtPorcentajeBarra');
    const parrafoBarra = document.getElementById('parrafoBarra');

    // COMPORTAMIENTOS
    btnIrASocios.addEventListener('click', () => {
        window.location.href = 'socios.php';
    });
    btnIrACobranza.addEventListener('click', () => {
        window.location.href = 'cobranza.php';
    });

    h2BimestreActual.textContent = obtenerBimestreActual();
    asignarNombreAdministrador();

    const datos = leerDatosIniciales();

    if (datos) mostrarDatos(datos);

    // FUNCIONES
    function asignarNombreAdministrador() {
        const usuario = JSON.parse(sessionStorage.getItem('usuarioLogeado'))?.usuarioEncontrado;

        spanNombreUsuario.textContent = usuario ? `${usuario.nombre} ${usuario.apellido}` : '';
    }

    function mostrarDatos({ socios, pagaron, visitados, pendientes }) {
        const porcentaje = calcularPorcentaje(pagaron, socios);

        h2TotalSocios.textContent = socios;

        h2PagaronBimestre.textContent = pagaron;
        pagaronBimestre.textContent = textoPorcentaje(pagaron, socios);

        h2SociosVisitados.textContent = visitados;
        sociosVisitados.textContent = textoPorcentaje(visitados, socios);

        h2PendientesPago.textContent = pendientes;
        pendientesDePago.textContent = textoPorcentaje(pendientes, socios);

        barraCompleta.style.width = `${porcentaje}%`;
        txtPorcentajeBarra.innerHTML = `<b>${porcentaje}%</b>`;
        parrafoBarra.textContent = `${pagaron} de ${socios} socios pagaron el bimestre actual.`;
    }

    function textoPorcentaje(cantidad, total) {
        return total === 0 ? 'No hay socios registrados.' : `${calcularPorcentaje(cantidad, total)}% del total`;
    }

    function calcularPorcentaje(cantidad, total) {
        return total === 0 ? 0 : Math.round((cantidad / total) * 100);
    }
}
