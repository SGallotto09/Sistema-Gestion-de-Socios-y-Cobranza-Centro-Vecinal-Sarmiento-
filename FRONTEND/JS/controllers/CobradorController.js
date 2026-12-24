import { SocioApi } from "../api/SociosApi.js";
import { VisitaApi } from "../api/VisitaApi.js";
import { PagosApi } from "../api/PagosApi.js";
import { SeguimientoCobradorApi } from "../api/SeguimientoCobradorApi.js";
import {mostrarModalExito, mostrarModalError} from "./ModalExitoYErrorController.js";

document.addEventListener('DOMContentLoaded', iniciarCobrador);

function iniciarCobrador() {
    lucide.createIcons();

    const socioApi = new SocioApi();
    const visitaApi = new VisitaApi();
    const pagosApi = new PagosApi();
    const seguimientoApi = new SeguimientoCobradorApi();
    let socios = [];

    //                        PANTALLA MAIN

    const h2BimestreActual = document.getElementById('h2BimestreActual');
    const buscador = document.getElementById('txtBuscarSocio');
    const listaSocios = document.getElementById('listaSocios');
    const txtCantidadSocios = document.getElementById('txtCantidadSocios');
    const btnAccionSocio = document.getElementById('btnAccionSocio');
    const btnSeguimiento = document.getElementById('btnSeguimiento');
    const estadoSeguimiento = document.getElementById('estadoSeguimiento');
    let seguimientoActivo = false;
    let watchUbicacion = null;
    let intervaloUbicacion = null;
    let ultimaPosicion = null;
    let enviandoUbicacion = false;

    //                        MODALES

    let txtInfoSocio = document.getElementsByClassName('dataSocio');
    // MODAL ACCIONES SOCIO
    const modalAccionesSocio = document.getElementById('modalAccionesSocio');
    let txtDniTelefonoSocio = document.getElementsByClassName('dataSocioDniTelefono');
    const btnAbrirModalEstadoPago = document.getElementById('btnModalEstadoPago');
    const btnAbrirModalVisita = document.getElementById('btnModalVisita');
    let tituloNombreSocio = document.getElementsByClassName('tituloNombreSocio');

    // MODAL REGISTRAR VISITA
    const modalRegistrarVisita = document.getElementById('modalRegistrarVisita');
    let txtContadorVisitas = document.getElementById('txtContadorVisitas');
    const btnRegistrarVisita = document.getElementById('btnRegistrarVisita');

    // MODAL EDITAR ESTADO PAGO SOCIO
    const modalEditarEstadoPagoSocio = document.getElementById('modalEditarEstadoPagoSocio');
    let txtNumeroCuotaSocio = document.getElementById('txtNumeroCuota');
    let idCuota = null;
    let estadoOriginalPago = null;
    const btnGuardarCambios = document.getElementById('btnGuardarCambios');

    const botonesCancelar = document.querySelectorAll('.modal_boton_cancelar');
    const botonesCerrarModal = document.querySelectorAll('.modal_close');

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

    buscador.addEventListener('input', () => {
        const texto = buscador.value.trim();

        filtrarSocios(texto);
    });

    listaSocios.addEventListener('click', async (e) => {
        const fila = e.target.closest('.card-socio');

        const idSocio = parseInt(fila.dataset.id);
        idCuota = parseInt(fila.dataset.idCuota);
        txtNumeroCuotaSocio.textContent = `Número de cuota: ${idCuota}`;

        for (let i = 0; i < socios.length; i++) {
            if (idSocio === socios[i].id) {
                for (let j = 0; j < txtInfoSocio.length; j++) {
                    tituloNombreSocio[j].textContent = `${socios[i].id} - ${socios[i].apellido} ${socios[i].nombre}`
                    txtInfoSocio[j].textContent = `Dirección: ${socios[i].calle} ${socios[i].altura}`;
                }

                for (let x = 0; x < txtDniTelefonoSocio.length; x++) {
                    txtDniTelefonoSocio[x].innerHTML = `
                        <span>DNI: ${formatearDNI(socios[i].dni)}</span>
                        <span>| Teléfono: ${socios[i].telefono}</span>
                    `;
                }

                estadoOriginalPago = parseInt(socios[i].estadoCuota);
                if (estadoOriginalPago === 0) {
                    estadoOriginalPago = 'noPagado'
                }
                else {
                    estadoOriginalPago = 'pagado'
                }
                break;
            }
        }

        try {
            txtContadorVisitas.textContent = await obtenerCantidadVisitasPorCuota(idCuota);
        } catch (error) {
            console.error('Error al obtener cantidad de visitas:', error);
            txtContadorVisitas.textContent = 'Error';
        }

        openModal(modalAccionesSocio);
    });

    btnAbrirModalEstadoPago.addEventListener('click', () => {
        closeModal(modalAccionesSocio);
        const radioPago = document.querySelector(`input[name="estadoPago"][value="${estadoOriginalPago}"]`);

        if (radioPago) {
            radioPago.checked = true;
        }
        openModal(modalEditarEstadoPagoSocio);
    });

    btnGuardarCambios.addEventListener('click', async () => {
        const radioPagado = document.querySelector('input[name="estadoPago"]:checked');

        if (!radioPagado) {
            alert('Se requiere marcar una opción de estado.');
            return;
        }

        if (radioPagado.value !== estadoOriginalPago) {
            try {
                const pago = await pagosApi.registerPago(idCuota);

                if (pago.message.includes('creado')) {
                    mostrarModalExito('Pago registrado', pago.message);
                } else {
                    mostrarModalExito('Pago actualizado', pago.message);
                }
                
                await cargarSocios();
            } catch (error) {
                mostrarModalError('Error al actualizar el pago', error.message);
            }
        }

        closeModal(modalEditarEstadoPagoSocio);
    });

    btnAbrirModalVisita.addEventListener('click', () => {
        closeModal(modalAccionesSocio);
        openModal(modalRegistrarVisita);
    });

    btnRegistrarVisita.addEventListener('click', async () => {
        try {
            const visitaCreada = await visitaApi.createVisita(idCuota);
            mostrarModalExito('Visita registrada', visitaCreada.message);

            closeModal(modalRegistrarVisita);
        } catch (error) {
            mostrarModalError('Error al registrar la visita', error.message);
        }
    });

    botonesCancelar.forEach(boton => {
        boton.addEventListener('click', () => {
            closeModal(boton.closest('.modal'));
        })
    });

    botonesCerrarModal.forEach(boton => {
        boton.addEventListener('click', () => {
            closeModal(boton.closest('.modal'));
        })
    });

    function openModal(modal) {
        modal.classList.add('modal--show');
    }

    function closeModal(modal) {
        modal.classList.remove('modal--show');
    }

    function obtenerBimestreActual() {
        const fecha = new Date();

        const meses = [
            "Enero",
            "Febrero",
            "Marzo",
            "Abril",
            "Mayo",
            "Junio",
            "Julio",
            "Agosto",
            "Septiembre",
            "Octubre",
            "Noviembre",
            "Diciembre"
        ];

        const mesActual = fecha.getMonth();
        const mesProximo = (mesActual + 1) % 12;
        h2BimestreActual.textContent = `${meses[mesActual]} - ${meses[mesProximo]}`;
    }

    function compaginarSocios(sociosAMostrar) {
        if (sociosAMostrar.length === 0) {
            listaSocios.innerHTML = `
                <div class="mensaje-sin-socios">
                    <div class="sin-socios-contenido">

                        <div class="sin-socios-icono">
                            <i data-lucide="users-round"></i>
                        </div>

                        <h3>No hay socios registrados</h3>

                        <p>
                            Actualmente no hay socios para mostrar.
                        </p>

                    </div>
                </div>
            `;

            lucide.createIcons();
            return;
        }
        
        let filas = '';

        for (let i = 0; i < sociosAMostrar.length; i++) {
            filas += 
                `<button data-id="${sociosAMostrar[i].id}" data-id-cuota="${sociosAMostrar[i].idCuota}" class="card-socio" type="button" id="btnAccionSocio">
                    <div class="numero-socio">
                        <span>Nº</span>
                        <strong>${sociosAMostrar[i].id}</strong>
                    </div>

                    <div class="datos-socio">
                        <h2>${sociosAMostrar[i].apellido} ${sociosAMostrar[i].nombre}</h2>

                        <div class="dni">
                            <i data-lucide="id-card"></i>
                            <span>DNI: ${formatearDNI(sociosAMostrar[i].dni)}</span>
                        </div>
                    </div>

                    <div class="flecha">
                        <i data-lucide="chevron-right"></i>
                    </div>
                </button>`;
        }
        
        listaSocios.innerHTML = filas;
        lucide.createIcons();
    }

    function formatearDNI(dni) {
        return new Intl.NumberFormat('es-AR').format(dni);
    }

    async function cargarSocios() {
        socios = await socioApi.obtenerSociosCobranza();

        socios = Array.isArray(socios) ? socios : [];

        const sociosImpresion = socios.filter(socio => Number(socio.estadoCuota) === 0).sort((a, b) => {
            const comparacionBarrio = a.barrio.toLowerCase().localeCompare(b.barrio.toLowerCase());

            if (comparacionBarrio !== 0) {
                return comparacionBarrio;
            }

            const comparacionCalle = a.calle.localeCompare(b.calle);

            if (comparacionCalle !== 0) {
                return comparacionCalle;
            }

            return Number(a.altura) - Number(b.altura);
        });

        txtCantidadSocios.textContent = `${sociosImpresion.length} socios con cuota pendiente de pago`;
        compaginarSocios(sociosImpresion);
    }

    async function obtenerCantidadVisitasPorCuota(_idCuota) {
        let visitas = await visitaApi.getCantidadVisitas(_idCuota);
        return visitas;
    }

    function filtrarSocios(texto) {
        const resultado = socios.filter(socio => {

            const nombreCompleto = `${socio.nombre} ${socio.apellido}`.toLowerCase();
            const dni = socio.dni.toString();

            return nombreCompleto.includes(texto.toLowerCase()) || dni.includes(texto);
        });

        compaginarSocios(resultado);
    }

    obtenerBimestreActual();
    cargarSocios();
}
