export class SeguimientoCobradorApi {
    async enviar(accion, posicion = null) {
        const datos = { accion };

        if (posicion) {
            datos.latitud = posicion.coords.latitude;
            datos.longitud = posicion.coords.longitude;
            datos.precision = posicion.coords.accuracy;
        }

        const response = await fetch('/Proyecto/BACKEND/controllers/SeguimientoCobradorController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });

        const resultado = await response.json();
        if (!response.ok) throw new Error(resultado.message || 'No se pudo actualizar el seguimiento.');
        return resultado;
    }

    async getActivos() {
        const response = await fetch('/Proyecto/BACKEND/controllers/SeguimientoCobradorController.php');
        const seguimientos = await response.json();

        if (!response.ok) throw new Error(seguimientos.message || 'No se pudo consultar el seguimiento.');
        return seguimientos;
    }
}
