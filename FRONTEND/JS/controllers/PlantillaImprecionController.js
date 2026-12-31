import { escaparHtml, estaPagado, formatearAltura, formatearDNI } from "../utils/sociosUtils.js";

function cargarSocios() {
    const socios = JSON.parse(document.getElementById('datosIniciales').textContent) ?? [];
    const tbody = document.getElementById('tablaSocios');

    const sociosImpresion = socios.filter(socio => !estaPagado(socio)).sort((a, b) => {
        const comparacionBarrio = a.barrio.toLowerCase().localeCompare(b.barrio.toLowerCase());

        if (comparacionBarrio !== 0) {
            return comparacionBarrio;
        }

        const comparacionCalle = a.calle.localeCompare(b.calle);

        if (comparacionCalle !== 0) {
            return comparacionCalle;
        }

        return Number(a.altura) - Number(b.altura);
    });

    tbody.innerHTML = sociosImpresion.map(socio => `
        <tr>
            <td class="col-numero">${socio.id}</td>
            <td class="col-apellido">${escaparHtml(socio.apellido)}</td>
            <td class="col-nombre">${escaparHtml(socio.nombre)}</td>
            <td class="col-dni">${formatearDNI(socio.dni)}</td>
            <td class="col-telefono">${socio.telefono}</td>
            <td class="col-barrio">${escaparHtml(socio.barrio)}</td>
            <td class="col-calle">${escaparHtml(socio.calle)}</td>
            <td class="col-altura">${formatearAltura(socio.altura)}</td>
        </tr>
    `).join('');
}

function mostrarFecha() {
    const fecha = new Date();
    const fechaFormateada = fecha.toLocaleDateString('es-AR');

    document.getElementById('fecha').textContent = `Fecha de impresión: ${fechaFormateada}`;
}

document.getElementById('btnImprimir').addEventListener('click', () => {
    window.print();
});

cargarSocios();
mostrarFecha();
