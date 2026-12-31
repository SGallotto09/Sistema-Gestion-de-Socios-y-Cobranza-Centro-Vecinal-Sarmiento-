import { pedir } from "./pedir.js";

export class LinkAccesoApi {
    registerLinkAcceso(idCobrador, duracionToken) {
        return pedir('LinkAccesoController.php', 'POST', {
            idCobrador: idCobrador,
            duracionToken: duracionToken
        });
    }
}
