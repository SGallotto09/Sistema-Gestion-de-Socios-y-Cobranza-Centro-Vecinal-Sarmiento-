import { pedir } from "./pedir.js";

export class SocioApi {
    obtenerSocios() {
        return pedir('SocioController.php');
    }

    obtenerSociosDadosDeBaja() {
        return pedir('SocioController.php?accion=bajas');
    }

    obtenerSociosCobranza() {
        return pedir('SocioController.php?accion=cobranza');
    }

    // QUEDA EN ESPERA HASTA QUE HAY UN CAMBIO: DEVUELVE EL LISTADO AL DÍA, O SOLO LA MARCA SI NO HUBO NOVEDADES
    esperarCambiosCobranza(marca) {
        return pedir(`CobranzaEnVivoController.php?marca=${encodeURIComponent(marca)}`);
    }

    darDeAltaSocio(_nombre, _apellido, _dni, _telefono, _barrio, _calle, _altura) {
        return pedir('SocioController.php', 'POST', {
            nombre: _nombre,
            apellido: _apellido,
            dni: _dni,
            telefono: _telefono,
            barrio: _barrio,
            calle: _calle,
            altura: _altura
        });
    }

    editarSocio(_id, _nombre, _apellido, _dni, _telefono, _barrio, _calle, _altura) {
        return pedir('SocioController.php', 'PUT', {
            id: _id,
            nombre: _nombre,
            apellido: _apellido,
            dni: _dni,
            telefono: _telefono,
            barrio: _barrio,
            calle: _calle,
            altura: _altura
        });
    }

    eliminarSocio(idEliminar) {
        return pedir('SocioController.php', 'DELETE', {
            id: idEliminar
        });
    }

    reactivarSocio(id) {
        return pedir('SocioController.php', 'PATCH', {
            id: id
        });
    }
}
