// FUNCIONES QUE COMPARTEN SOCIOS, COBRANZA, COBRADOR Y LA PLANILLA DE IMPRESIÓN

// PASA A MINÚSCULAS Y SACA TILDES Y APÓSTROFOS: "benitez" ENCUENTRA A "Benítez" Y "dangelo" A "D'Angelo"
function normalizarTexto(texto) {
    return String(texto ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f'’]/g, '')
        .toLowerCase();
}

// DEVUELVE LOS SOCIOS QUE TIENEN TODAS LAS PALABRAS BUSCADAS, SIN IMPORTAR EL ORDEN EN QUE SE ESCRIBAN
export function buscarSocios(socios, texto) {
    const palabras = normalizarTexto(texto)
        .replace(/(\d)[\s.-]+(?=\d)/g, '$1') // 30.123.456, 3564-123456 Y 3564 123456 SE BUSCAN COMO UN SOLO NÚMERO
        .split(/\s+/)
        .filter(palabra => palabra !== '');

    if (palabras.length === 0) return socios;

    const contienen = datos => {
        const textoSocio = normalizarTexto(datos.join(' '));
        return palabras.every(palabra => textoSocio.includes(palabra));
    };

    // PRIMERO EL Nº DE SOCIO EXACTO, DESPUÉS NOMBRE O DNI, Y AL FINAL TELÉFONO O DIRECCIÓN
    const obtenerPrioridad = socio => {
        const datosPersonales = [socio.apellido, socio.nombre, socio.dni];
        const datosContacto = [socio.telefono, socio.barrio, socio.calle, formatearAltura(socio.altura)];

        if (String(socio.id) === palabras.join(' ')) return 1;
        if (contienen(datosPersonales)) return 2;
        if (contienen([...datosPersonales, ...datosContacto])) return 3;
        return null;
    };

    return socios
        .map(socio => ({ socio, prioridad: obtenerPrioridad(socio) }))
        .filter(resultado => resultado.prioridad !== null)
        .sort((a, b) => a.prioridad - b.prioridad)
        .map(resultado => resultado.socio);
}

// LAS DIRECCIONES SIN NÚMERO SE GUARDAN CON ALTURA 0
export function formatearAltura(altura) {
    return Number(altura) === 0 ? 'S/N' : String(altura);
}

export function formatearDNI(dni) {
    return new Intl.NumberFormat('es-AR').format(dni);
}

export function estaPagado(socio) {
    return Number(socio.estadoCuota) === 1;
}

// DEVUELVE UNA COPIA ORDENADA. SI NO SE ELIGIÓ NINGÚN ORDEN QUEDA COMO VIENE: POR APELLIDO Y NOMBRE
export function ordenarSocios(socios, criterio) {
    const comparar = campo => (a, b) => a[campo].toLowerCase().localeCompare(b[campo].toLowerCase());
    const ordenados = [...socios];

    switch (criterio) {
        case 'Numero socio':
            return ordenados.sort((a, b) => a.id - b.id);

        case 'DNI':
            return ordenados.sort((a, b) => a.dni - b.dni);

        case 'Barrio':
            return ordenados.sort((a, b) => comparar('barrio')(a, b) || comparar('calle')(a, b));

        case 'Calle':
            return ordenados.sort(comparar('calle'));

        default:
            return ordenados;
    }
}

// CELDAS IGUALES EN SOCIOS Y EN DADOS DE BAJA. LAS CLASES col-... SIRVEN PARA ARMAR LA TARJETA EN CELULAR (VER responsive.css)
export function crearCeldasSocio(socio) {
    return `
        <td class="col-numero">${socio.id}</td>
        <td class="col-apellido">${escaparHtml(socio.apellido)}</td>
        <td class="col-nombre">${escaparHtml(socio.nombre)}</td>
        <td class="col-dni">${socio.dni}</td>
        <td class="col-telefono">${socio.telefono}</td>
        <td class="col-barrio">${escaparHtml(socio.barrio)}</td>
        <td class="col-calle">${escaparHtml(socio.calle)}</td>
        <td class="col-altura">${formatearAltura(socio.altura)}</td>
        <td class="col-periodo">${escaparHtml(socio.titulo)}</td>
    `;
}

export function escaparHtml(texto) {
    return String(texto ?? '').replace(/[&<>"']/g, caracter => `&#${caracter.charCodeAt(0)};`);
}
