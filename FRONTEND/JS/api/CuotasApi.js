export class CuotasApi {
    async getHistorialCuotasSocio(idSocio) {
        const response = await fetch(`/Proyecto/BACKEND/controllers/CuotaController.php?accion=historialSocio&idSocio=${encodeURIComponent(idSocio)}`);
        const historial = await response.json();

        if (!response.ok) {
            throw new Error(historial.message || 'No se pudo cargar el historial de cuotas.');
        }

        return historial;
    }

    async getCantidadCuotasSinPagar() {
        const response = await fetch('/Proyecto/BACKEND/controllers/CuotaController.php')

        const cantidadCuotasSinPagar = await response.json();

        return cantidadCuotasSinPagar;
    }
}
