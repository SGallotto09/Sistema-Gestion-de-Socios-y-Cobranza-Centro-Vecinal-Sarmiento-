const MESES = [
    "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
    "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
];

export function obtenerBimestreActual() {
    const mesActual = new Date().getMonth();

    return `${MESES[mesActual]} - ${MESES[(mesActual + 1) % 12]}`;
}
