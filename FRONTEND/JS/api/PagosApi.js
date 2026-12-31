import { pedir } from "./pedir.js";

export class PagosApi {
    // pagado: true REGISTRA EL PAGO, false LO ANULA
    registerPago(idCuota, pagado) {
        return pedir('PagoController.php', 'POST', {
            id_cuota: idCuota,
            pagado: pagado
        });
    }
}
