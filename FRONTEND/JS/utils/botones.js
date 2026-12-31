// DESHABILITA EL BOTÓN MIENTRAS SE GUARDA: UN DOBLE CLIC NO MANDA EL PEDIDO DOS VECES
export async function guardarConBoton(boton, accion) {
    boton.disabled = true;

    try {
        await accion();
    } finally {
        boton.disabled = false;
    }
}
