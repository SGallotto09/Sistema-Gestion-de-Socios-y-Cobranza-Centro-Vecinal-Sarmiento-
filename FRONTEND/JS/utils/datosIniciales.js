import { mostrarModalError } from "../controllers/ModalErrorController.js";

// LA PÁGINA YA LLEGA CON SUS DATOS ADENTRO (VER PAGES/componentes/cabecera.php): NO HAY QUE HACER OTRO PEDIDO PARA MOSTRARLOS
export function leerDatosIniciales() {
    const datos = JSON.parse(document.getElementById('datosIniciales').textContent);

    if (datos === null) {
        mostrarModalError('No se pudieron cargar los datos', 'La base de datos no responde. Recargá la página en unos segundos.');
    }

    return datos;
}
