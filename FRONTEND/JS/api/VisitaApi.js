import { pedir } from "./pedir.js";

export class VisitaApi {
    createVisita(_idCuota) {
        return pedir('VisitaController.php', 'POST', {
            idCuota: _idCuota
        });
    }
}
