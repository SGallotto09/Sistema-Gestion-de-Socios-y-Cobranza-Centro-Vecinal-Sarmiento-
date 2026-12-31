// HACE UN PEDIDO AL SERVIDOR Y DEVUELVE LA RESPUESTA. SI ALGO FALLA, LANZA UN ERROR CON UN MENSAJE LISTO PARA MOSTRAR
export async function pedir(controlador, metodo = 'GET', datos) {
    let response;
    let resultado;

    try {
        response = await fetch(`/Proyecto/BACKEND/controllers/${controlador}`, {
            method: metodo,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datos),
            keepalive: metodo !== 'GET' // LO QUE SE ESTÁ GUARDANDO LLEGA AL SERVIDOR AUNQUE SE CIERRE LA PANTALLA
        });
    } catch {
        throw new Error('No hay conexión con el servidor. Revisá tu internet e intentá de nuevo.');
    }

    // LA SESIÓN TERMINÓ O EL LINK VENCIÓ: AL RECARGAR, LA PÁGINA LLEVA AL LOGIN O LE AVISA AL COBRADOR
    if (response.status === 401) {
        window.location.reload();
        return new Promise(() => {});
    }

    try {
        resultado = await response.json();
    } catch {
        throw new Error('El servidor no pudo responder. Intentá de nuevo en unos segundos.');
    }

    if (!response.ok) {
        throw new Error(resultado.message);
    }

    return resultado;
}
