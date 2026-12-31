import { pedir } from "./pedir.js";

export class SeguimientoCobradorApi {
    enviar(accion, posicion = null) {
        const datos = { accion };

        if (posicion) {
            datos.latitud = posicion.coords.latitude;
            datos.longitud = posicion.coords.longitude;
            datos.precision = posicion.coords.accuracy;
        }

        return pedir('SeguimientoCobradorController.php', 'POST', datos);
    }

    getActivos() {
        return pedir('SeguimientoCobradorController.php');
    }
}
