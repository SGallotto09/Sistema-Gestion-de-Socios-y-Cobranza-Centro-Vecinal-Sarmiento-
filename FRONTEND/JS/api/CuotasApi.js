import { pedir } from "./pedir.js";

export class CuotasApi {
    getHistorialCuotasSocio(idSocio) {
        return pedir(`CuotaController.php?accion=historialSocio&idSocio=${encodeURIComponent(idSocio)}`);
    }
}
