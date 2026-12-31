import { SocioApi } from "../api/SociosApi.js";
import { VisitaApi } from "../api/VisitaApi.js";
import { PagosApi } from "../api/PagosApi.js";
import { SeguimientoCobradorApi } from "../api/SeguimientoCobradorApi.js";
import { mostrarModalError } from "./ModalErrorController.js";
import { leerDatosIniciales } from "../utils/datosIniciales.js";
import { obtenerBimestreActual } from "../utils/fechas.js";
import { buscarSocios, escaparHtml, estaPagado, formatearAltura, formatearDNI } from "../utils/sociosUtils.js";

iniciarCobrador();

function iniciarCobrador() {
    const socioApi = new SocioApi();
    const visitaApi = new VisitaApi();
    const pagosApi = new PagosApi();
    const seguimientoApi = new SeguimientoCobradorApi();
    let socios = ordenarPorRecorrida(leerDatosIniciales() ?? []);
    let guardando = 0;

    //                        PANTALLA MAIN

    const h2BimestreActual = document.getElementById('h2BimestreActual');
    const buscador = document.getElementById('txtBuscarSocio');
    const listaSocios = document.getElementById('listaSocios');
    const txtCantidadSocios = document.getElementById('txtCantidadSocios');
    const btnSeguimiento = document.getElementById('btnSeguimiento');
    const estadoSeguimiento = document.getElementById('estadoSeguimiento');
    let seguimientoActivo = false;
    let watchUbicacion = null;
    let intervaloUbicacion = null;
    let ultimaPosicion = null;
    let enviandoUbicacion = false;

    //                        MODALES

    const tituloNombreSocio = document.querySelectorAll('.tituloNombreSocio');
    const txtInfoSocio = document.querySelectorAll('.dataSocio');
    const txtDniTelefonoSocio = document.querySelectorAll('.dataSocioDniTelefono');
    let socioElegido = null;

    // MODAL ACCIONES SOCIO
    const modalAccionesSocio = document.getElementById('modalAccionesSocio');
    const btnAbrirModalPago = document.getElementById('btnModalPago');
    const tituloAccionPago = document.getElementById('tituloAccionPago');
    const detalleAccionPago = document.getElementById('detalleAccionPago');
    const btnAbrirModalVisita = document.getElementById('btnModalVisita');
    const txtContadorVisitas = document.getElementById('txtContadorVisitas');

    // MODAL REGISTRAR VISITA
    const modalRegistrarVisita = document.getElementById('modalRegistrarVisita');
    const btnRegistrarVisita = document.getElementById('btnRegistrarVisita');

    // MODAL REGISTRAR PAGO
    const modalRegistrarPago = document.getElementById('modalRegistrarPago');
    const btnRegistrarPago = document.getElementById('btnRegistrarPago');

    const botonesCancelar = document.querySelectorAll('.modal_boton_cancelar');
    const botonesCerrarModal = document.querySelectorAll('.modal_close');

    //                        SEGUIMIENTO

    btnSeguimiento.addEventListener('click', async () => {
        if (seguimientoActivo) {
            await detenerSeguimiento();
            return;
        }

        if (!window.isSecureContext || !navigator.geolocation) {
            mostrarModalError('Ubicación no disponible', 'Para iniciar el seguimiento, abre el sistema desde localhost o una conexión HTTPS y habilita la ubicación.');
            return;
        }

        btnSeguimiento.disabled = true;
        estadoSeguimiento.textContent = 'Obteniendo ubicación…';

        try {
            const posicion = await obtenerUbicacionActual();
            await seguimientoApi.enviar('iniciar', posicion);
            ultimaPosicion = posicion;
            seguimientoActivo = true;
            actualizarEstadoSeguimiento();

            watchUbicacion = navigator.geolocation.watchPosition(
                posicion => {
                    ultimaPosicion = posicion;
                    actualizarUbicacion();
                },
                error => {
                    estadoSeguimiento.textContent = 'No se pudo actualizar la ubicación';
                    console.error('Error de ubicación:', error.message);
                },
                { enableHighAccuracy: true, maximumAge: 10000, timeout: 20000 }
            );

            intervaloUbicacion = setInterval(actualizarUbicacion, 20000);
        } catch (error) {
            estadoSeguimiento.textContent = 'Seguimiento detenido';
            const mensaje = error.code === 1
                ? 'El navegador no autorizó el acceso a la ubicación.'
                : error.code === 3
                    ? 'Se agotó el tiempo para obtener la ubicación. Inténtalo de nuevo.'
                    : 'No se pudo obtener la ubicación del dispositivo.';
            mostrarModalError('No se pudo iniciar el seguimiento', mensaje);
        } finally {
            btnSeguimiento.disabled = false;
        }
    });

    window.addEventListener('pagehide', () => {
        if (!seguimientoActivo) return;

        limpiarSeguimientoLocal();
        const datos = new Blob([JSON.stringify({ accion: 'detener' })], { type: 'application/json' });
        navigator.sendBeacon('/Proyecto/BACKEND/controllers/SeguimientoCobradorController.php', datos);
    });

    window.addEventListener('pageshow', () => {
        if (!seguimientoActivo) {
            estadoSeguimiento.textContent = 'Seguimiento detenido';
            actualizarBotonSeguimiento();
        }
    });

    async function obtenerUbicacionActual() {
        return new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                maximumAge: 0,
                timeout: 20000
            });
        });
    }

    async function actualizarUbicacion() {
        if (!seguimientoActivo || !ultimaPosicion || enviandoUbicacion) return;

        enviandoUbicacion = true;
        try {
            await seguimientoApi.enviar('actualizar', ultimaPosicion);
            estadoSeguimiento.textContent = 'Seguimiento activo · ubicación actualizada';
        } catch (error) {
            estadoSeguimiento.textContent = 'Sin conexión · se reintentará';
            console.error('No se pudo enviar la ubicación:', error);
        } finally {
            enviandoUbicacion = false;
        }
    }

    async function detenerSeguimiento() {
        limpiarSeguimientoLocal();
        btnSeguimiento.disabled = true;
        estadoSeguimiento.textContent = 'Deteniendo seguimiento…';

        try {
            await seguimientoApi.enviar('detener');
            estadoSeguimiento.textContent = 'Seguimiento detenido';
        } catch (error) {
            const datos = new Blob([JSON.stringify({ accion: 'detener' })], { type: 'application/json' });
            navigator.sendBeacon('/Proyecto/BACKEND/controllers/SeguimientoCobradorController.php', datos);
            estadoSeguimiento.textContent = 'Se solicitó detener el seguimiento';
            mostrarModalError('No se pudo confirmar la detención', error.message);
        } finally {
            actualizarBotonSeguimiento();
            btnSeguimiento.disabled = false;
        }
    }

    function limpiarSeguimientoLocal() {
        seguimientoActivo = false;
        if (watchUbicacion !== null) navigator.geolocation.clearWatch(watchUbicacion);
        if (intervaloUbicacion !== null) clearInterval(intervaloUbicacion);
        watchUbicacion = null;
        intervaloUbicacion = null;
        ultimaPosicion = null;
    }

    function actualizarEstadoSeguimiento() {
        estadoSeguimiento.textContent = 'Seguimiento activo · compartiendo ubicación';
        actualizarBotonSeguimiento();
    }

    function actualizarBotonSeguimiento() {
        btnSeguimiento.textContent = seguimientoActivo ? 'Detener seguimiento' : 'Iniciar seguimiento';
        btnSeguimiento.classList.toggle('seguimiento-activo', seguimientoActivo);
    }

    //                        LISTADO DE SOCIOS

    buscador.addEventListener('input', mostrarSocios);

    listaSocios.addEventListener('click', (e) => {
        const tarjeta = e.target.closest('.card-socio');

        if (tarjeta) abrirAccionesSocio(socios.find(socio => String(socio.id) === tarjeta.dataset.id));
    });

    btnAbrirModalPago.addEventListener('click', () => {
        closeModal(modalAccionesSocio);
        openModal(modalRegistrarPago);
    });

    btnAbrirModalVisita.addEventListener('click', () => {
        closeModal(modalAccionesSocio);
        openModal(modalRegistrarVisita);
    });

    btnRegistrarPago.addEventListener('click', registrarPago);
    btnRegistrarVisita.addEventListener('click', registrarVisita);

    [...botonesCancelar, ...botonesCerrarModal].forEach(boton => {
        boton.addEventListener('click', () => closeModal(boton.closest('.modal')));
    });

    h2BimestreActual.textContent = obtenerBimestreActual();
    mostrarSocios();

    function openModal(modal) {
        modal.classList.add('modal--show');
    }

    // DEVUELVE false SI YA ESTABA CERRADO, ASÍ UN DOBLE CLIC EN "GUARDAR" NO GUARDA DOS VECES
    function closeModal(modal) {
        const estabaAbierto = modal.classList.contains('modal--show');

        modal.classList.remove('modal--show');

        return estabaAbierto;
    }

    function abrirAccionesSocio(socio) {
        const pagado = estaPagado(socio);
        socioElegido = socio;

        tituloNombreSocio.forEach(titulo => titulo.textContent = `${socio.id} - ${socio.apellido} ${socio.nombre}`);
        txtInfoSocio.forEach(info => info.textContent = `Dirección: ${socio.calle} ${formatearAltura(socio.altura)}`);
        txtDniTelefonoSocio.forEach(dato => dato.textContent = `DNI: ${formatearDNI(socio.dni)} | Teléfono: ${socio.telefono}`);
        txtContadorVisitas.textContent = socio.cantidadVisitas;

        // UN PAGO YA REGISTRADO SOLO LO PUEDE ANULAR ADMINISTRACIÓN
        btnAbrirModalPago.disabled = pagado;
        tituloAccionPago.textContent = pagado ? 'Cuota pagada' : 'Registrar pago';
        detalleAccionPago.textContent = pagado ? 'Si es un error, avisale a administración.' : 'Registra el pago de la cuota actual.';

        openModal(modalAccionesSocio);
    }

    function registrarPago() {
        const { id, idCuota } = socioElegido;

        if (!closeModal(modalRegistrarPago)) return;

        // SE LIMPIA LA BÚSQUEDA PARA VOLVER AL LISTADO DE PENDIENTES Y SEGUIR LA RECORRIDA
        buscador.value = '';
        guardarAlInstante(id, { estadoCuota: 1 }, () => pagosApi.registerPago(idCuota, true), 'Error al registrar el pago');
    }

    function registrarVisita() {
        const { id, idCuota, cantidadVisitas } = socioElegido;

        if (!closeModal(modalRegistrarVisita)) return;

        guardarAlInstante(id, { cantidadVisitas: Number(cantidadVisitas) + 1 }, () => visitaApi.createVisita(idCuota), 'Error al registrar la visita');
    }

    // MUESTRA EL CAMBIO EN EL ACTO Y LO GUARDA MIENTRAS TANTO. SI NO SE PUDO GUARDAR, VUELVE A COMO ESTABA Y AVISA
    async function guardarAlInstante(idSocio, cambios, guardar, tituloError) {
        const socio = socios.find(item => item.id === idSocio) ?? {};
        const anterior = { ...socio };

        guardando++;
        Object.assign(socio, cambios);
        mostrarSocios();

        try {
            await guardar();
        } catch (error) {
            Object.assign(socio, anterior);
            mostrarSocios();
            mostrarModalError(tituloError, error.message);
        }

        guardando--;
        await actualizarSocios();
    }

    // TRAE LO QUE HAYAN CAMBIADO LOS DEMÁS. SI NO HAY SEÑAL SIGUE CON EL LISTADO QUE TIENE
    async function actualizarSocios() {
        try {
            const nuevosSocios = ordenarPorRecorrida(await socioApi.obtenerSociosCobranza());

            // SI MIENTRAS TANTO SE ESTÁ GUARDANDO OTRO CAMBIO, ESTE LISTADO PODRÍA NO TENERLO TODAVÍA
            if (guardando > 0 || JSON.stringify(nuevosSocios) === JSON.stringify(socios)) return;

            socios = nuevosSocios;
            mostrarSocios();
        } catch (error) {
            console.error('No se pudo actualizar el listado:', error.message);
        }
    }

    // BARRIO, CALLE Y ALTURA
    function ordenarPorRecorrida(lista) {
        return lista.sort((a, b) =>
            a.barrio.toLowerCase().localeCompare(b.barrio.toLowerCase()) ||
            a.calle.localeCompare(b.calle) ||
            Number(a.altura) - Number(b.altura)
        );
    }

    // SIN BÚSQUEDA SE MUESTRA SOLO LO QUE FALTA COBRAR. AL BUSCAR TAMBIÉN APARECEN LOS QUE YA PAGARON, CON SU ETIQUETA
    function mostrarSocios() {
        const hayBusqueda = buscador.value.trim() !== '';
        const resultado = hayBusqueda ? buscarSocios(socios, buscador.value) : socios.filter(socio => !estaPagado(socio));
        const esUno = resultado.length === 1;

        txtCantidadSocios.textContent = hayBusqueda
            ? `${resultado.length} ${esUno ? 'socio encontrado' : 'socios encontrados'}`
            : `${resultado.length} ${esUno ? 'socio' : 'socios'} con cuota pendiente de pago`;

        listaSocios.innerHTML = resultado.length > 0 ? resultado.map(crearTarjeta).join('') : crearMensajeVacio(hayBusqueda);
        lucide.createIcons();
    }

    function crearTarjeta(socio) {
        const visitas = Number(socio.cantidadVisitas);
        const etiquetaVisitas = visitas > 0 ? `<span class="etiqueta etiqueta-visitas">${visitas} ${visitas === 1 ? 'visita' : 'visitas'}</span>` : '';
        const etiquetaPagado = estaPagado(socio) ? '<span class="etiqueta etiqueta-pagado">Pagado</span>' : '';

        return `
            <button data-id="${socio.id}" class="card-socio" type="button">
                <div class="numero-socio">
                    <span>Nº</span>
                    <strong>${socio.id}</strong>
                </div>

                <div class="datos-socio">
                    <h2>${escaparHtml(`${socio.apellido} ${socio.nombre}`)}</h2>

                    <div class="direccion">
                        <i data-lucide="map-pin"></i>
                        <span>${escaparHtml(`${socio.calle} ${formatearAltura(socio.altura)}, ${socio.barrio}`)}</span>
                    </div>

                    <div class="dni">
                        <i data-lucide="id-card"></i>
                        <span>DNI: ${formatearDNI(socio.dni)}</span>
                        <div class="etiquetas">${etiquetaVisitas}${etiquetaPagado}</div>
                    </div>
                </div>

                <div class="flecha">
                    <i data-lucide="chevron-right"></i>
                </div>
            </button>
        `;
    }

    function crearMensajeVacio(hayBusqueda) {
        const titulo = hayBusqueda ? 'No encontramos a ese socio' : 'No hay cuotas pendientes';
        const detalle = hayBusqueda
            ? 'Probá con otro dato: nombre, DNI, teléfono o dirección.'
            : 'No quedan socios por cobrar en este bimestre.';

        return `
            <div class="mensaje-sin-socios">
                <div class="sin-socios-contenido">

                    <div class="sin-socios-icono">
                        <i data-lucide="users-round"></i>
                    </div>

                    <h3>${titulo}</h3>

                    <p>${detalle}</p>

                </div>
            </div>
        `;
    }
}
