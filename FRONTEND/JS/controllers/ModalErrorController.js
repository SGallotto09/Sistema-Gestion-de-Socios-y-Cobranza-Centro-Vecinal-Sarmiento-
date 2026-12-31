const modalError = document.getElementById('modalError');
const tituloModalError = document.getElementById('modalErrorTitulo');
const mensajeModalError = document.getElementById('modalErrorMensaje');
const btnAceptarError = document.getElementById('btnAceptarError');
let campoAnterior = null;

export function mostrarModalError(titulo, mensaje) {
    tituloModalError.textContent = titulo;
    mensajeModalError.textContent = mensaje;

    modalError.classList.add('activo');

    // EL FOCO PASA AL BOTÓN PARA PODER ACEPTAR CON ENTER, Y AL CERRAR VUELVE AL CAMPO QUE HAY QUE CORREGIR.
    // SE ESPERA CON setTimeout PORQUE ESE CAMPO SE MARCA (campo.focus()) DESPUÉS DE LLAMAR A ESTA FUNCIÓN
    setTimeout(() => {
        if (document.activeElement === btnAceptarError) return;

        campoAnterior = document.activeElement;
        btnAceptarError.focus();
    });
}

export function cerrarModalError() {
    modalError.classList.remove('activo');
    campoAnterior?.focus();
}

btnAceptarError.addEventListener('click', cerrarModalError);
