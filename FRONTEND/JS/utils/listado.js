const SOCIOS_POR_PAGINA = 10;

// TABLA CON PAGINADO QUE COMPARTEN SOCIOS, DADOS DE BAJA Y COBRANZA.
// CADA PANTALLA INDICA CÓMO SE ARMA SU FILA Y QUÉ MENSAJE MOSTRAR CUANDO NO HAY NADIE
export function crearListado({ crearFila, obtenerMensajeVacio }) {
    const tabla = document.querySelector('.tabla-socios');
    const tbodySocios = document.getElementById('tbodySocios');
    const tituloCantiadSocios = document.getElementById('tituloCantiadSocios');
    const contenedorPaginas = document.getElementById('contenedorPaginas');
    const btnAnterior = document.getElementById('btnAnterior');
    const btnSiguiente = document.getElementById('btnSiguiente');

    let socios = [];
    let paginaActual = 1;

    btnAnterior.addEventListener('click', () => pasarDePagina(paginaActual - 1));
    btnSiguiente.addEventListener('click', () => pasarDePagina(paginaActual + 1));

    function pasarDePagina(numero) {
        mostrarPagina(numero);

        // EN CELULAR LOS BOTONES QUEDAN DEBAJO DE TODO: SE VUELVE AL PRINCIPIO DEL LISTADO
        if (tabla.getBoundingClientRect().top < 0) tabla.scrollIntoView();
    }

    function mostrarPagina(numero) {
        const totalPaginas = Math.max(1, Math.ceil(socios.length / SOCIOS_POR_PAGINA));
        paginaActual = Math.min(Math.max(1, numero), totalPaginas);

        const inicio = (paginaActual - 1) * SOCIOS_POR_PAGINA;
        const sociosPagina = socios.slice(inicio, inicio + SOCIOS_POR_PAGINA);
        const hayPaginado = sociosPagina.length > 0;

        tbodySocios.innerHTML = hayPaginado ? sociosPagina.map(crearFila).join('') : crearFilaVacia();

        tituloCantiadSocios.textContent = `Mostrando ${inicio + 1} a ${inicio + sociosPagina.length} de ${socios.length} ${socios.length === 1 ? 'socio' : 'socios'}`;
        tituloCantiadSocios.style.display = hayPaginado ? 'flex' : 'none';
        btnAnterior.style.display = hayPaginado ? 'flex' : 'none';
        btnSiguiente.style.display = hayPaginado ? 'flex' : 'none';

        mostrarBotonesPaginas(hayPaginado ? totalPaginas : 0);
        lucide.createIcons();
    }

    function crearFilaVacia() {
        const { titulo, detalle } = obtenerMensajeVacio();

        return `
            <tr>
                <td colspan="10" class="mensaje-sin-socios">
                    <div class="sin-socios-contenido">
                        <div class="sin-socios-icono">
                            <i data-lucide="users-round"></i>
                        </div>

                        <h3>${titulo}</h3>

                        <p>${detalle}</p>
                    </div>
                </td>
            </tr>
        `;
    }

    function mostrarBotonesPaginas(totalPaginas) {
        contenedorPaginas.innerHTML = '';

        obtenerPaginasVisibles(totalPaginas).forEach(numero => {
            if (numero === '...') {
                const puntos = document.createElement('span');

                puntos.textContent = numero;
                puntos.classList.add('puntosPaginacion');
                contenedorPaginas.appendChild(puntos);
                return;
            }

            const boton = document.createElement('button');

            boton.classList.add('btnPagina');
            boton.classList.toggle('paginaActiva', numero === paginaActual);
            boton.textContent = numero;
            boton.addEventListener('click', () => pasarDePagina(numero));
            contenedorPaginas.appendChild(boton);
        });
    }

    // CON MUCHAS PÁGINAS SE MUESTRAN LA PRIMERA, LA ÚLTIMA Y LAS CERCANAS A LA ACTUAL
    function obtenerPaginasVisibles(total) {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        if (paginaActual <= 3) return [1, 2, 3, 4, '...', total];
        if (paginaActual < total - 2) return [1, '...', paginaActual - 1, paginaActual, paginaActual + 1, '...', total];

        return [1, '...', total - 3, total - 2, total - 1, total];
    }

    return {
        // PARA UNA BÚSQUEDA O UN FILTRO: EMPIEZA EN LA PRIMERA PÁGINA
        mostrar(nuevosSocios) {
            socios = nuevosSocios;
            mostrarPagina(1);
        },

        // PARA CUANDO CAMBIÓ ALGO: SE QUEDA EN LA MISMA PÁGINA, O VA A LA DEL SOCIO QUE SE INDIQUE
        actualizar(nuevosSocios, idSocio) {
            socios = nuevosSocios;

            const posicion = socios.findIndex(socio => socio.id === idSocio);

            mostrarPagina(posicion === -1 ? paginaActual : Math.floor(posicion / SOCIOS_POR_PAGINA) + 1);
        },

        // MARCA UN INSTANTE LA FILA DE UN SOCIO RECIÉN CARGADO, PARA UBICARLO EN EL LISTADO
        resaltar(idSocio) {
            tbodySocios.querySelector(`tr[data-id="${idSocio}"]`)?.classList.add('fila-nueva');
        }
    };
}
