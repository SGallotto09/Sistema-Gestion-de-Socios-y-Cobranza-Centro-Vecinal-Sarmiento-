import { SocioApi } from "../api/SociosApi.js";
import { mostrarModalError } from "./ModalErrorController.js";
import { leerDatosIniciales } from "../utils/datosIniciales.js";
import { crearListado } from "../utils/listado.js";
import { buscarSocios, crearCeldasSocio, ordenarSocios } from "../utils/sociosUtils.js";

iniciarSociosDadosDeBaja();

function iniciarSociosDadosDeBaja() {
    const socioApi = new SocioApi();
    const listado = crearListado({ crearFila, obtenerMensajeVacio });

    const tbodySocios = document.getElementById('tbodySocios');
    const txtBuscarSocio = document.getElementById('txtBuscarSocio');
    const txtSelectFiltro = document.getElementById('selectFiltro');

    let socios = leerDatosIniciales() ?? [];

    // COMPORTAMIENTOS

    txtBuscarSocio.addEventListener('input', () => listado.mostrar(filtrarSocios()));
    txtSelectFiltro.addEventListener('change', () => listado.mostrar(filtrarSocios()));

    tbodySocios.addEventListener('click', (e) => {
        const botonReactivar = e.target.closest('.reactivar');

        if (botonReactivar) reactivarSocio(botonReactivar.closest('tr').dataset.id);
    });

    listado.mostrar(filtrarSocios());

    // FUNCIONES

    function filtrarSocios() {
        return buscarSocios(ordenarSocios(socios, txtSelectFiltro.value), txtBuscarSocio.value);
    }

    // SALE DEL LISTADO EN EL ACTO Y SE GUARDA MIENTRAS TANTO. SI NO SE PUDO GUARDAR, VUELVE A APARECER Y AVISA
    async function reactivarSocio(id) {
        const anteriores = socios;

        socios = socios.filter(socio => String(socio.id) !== id);
        listado.actualizar(filtrarSocios());

        try {
            await socioApi.reactivarSocio(id);
        } catch (error) {
            socios = anteriores;
            listado.actualizar(filtrarSocios());
            mostrarModalError('Error al reactivar el socio', error.message);
            traerSocios();
        }
    }

    // SI ALGO FALLÓ PUDO SER PORQUE OTRA PERSONA LO CAMBIÓ ANTES: SE TRAE CÓMO QUEDÓ DE VERDAD
    async function traerSocios() {
        try {
            socios = await socioApi.obtenerSociosDadosDeBaja();
            listado.actualizar(filtrarSocios());
        } catch (error) {
            console.error('No se pudo actualizar el listado:', error.message);
        }
    }

    function crearFila(socio) {
        return `
            <tr data-id="${socio.id}">
                ${crearCeldasSocio(socio)}
                <td class="col-acciones">
                    <button type="button" class="iconoTabla reactivar" title="Reactivar socio">
                        <i data-lucide="user-round-check"></i>
                        <span>Reactivar</span>
                    </button>
                </td>
            </tr>
        `;
    }

    function obtenerMensajeVacio() {
        if (txtBuscarSocio.value.trim() !== '') {
            return {
                titulo: 'No encontramos socios con esa búsqueda',
                detalle: 'Probá con otro dato: apellido, nombre, DNI, teléfono o dirección.'
            };
        }

        return {
            titulo: 'No hay socios dados de baja',
            detalle: 'Los socios que des de baja van a aparecer acá.'
        };
    }
}
