import { SocioApi } from "../api/SociosApi.js";
import { CuotasApi } from "../api/CuotasApi.js";
import { PagosApi } from "../api/PagosApi.js";
import { LinkAccesoApi } from "../api/LinkAccesoApi.js";
import { UserApi } from "../api/UsuariosApi.js";
import { VisitaApi } from "../api/VisitaApi.js";
import { SeguimientoCobradorApi } from "../api/SeguimientoCobradorApi.js";
import { mostrarModalError } from "./ModalErrorController.js";
import { leerDatosIniciales } from "../utils/datosIniciales.js";
import { guardarConBoton } from "../utils/botones.js";
import { obtenerBimestreActual } from "../utils/fechas.js";
import { crearListado } from "../utils/listado.js";
import { buscarSocios, escaparHtml, estaPagado, formatearAltura, formatearDNI } from "../utils/sociosUtils.js";

iniciarCobranza();

function iniciarCobranza() {
    // VARIABLES

    // INSTANCIAS DE CLASES
    const socioApi = new SocioApi();
    const cuotasApi = new CuotasApi();
    const pagosApi = new PagosApi();
    const linkAccesoApi = new LinkAccesoApi();
    const userApi = new UserApi();
    const visitaApi = new VisitaApi();
    const seguimientoApi = new SeguimientoCobradorApi();

    //                      PANTALLA MAIN

    // FILTRO
    const txtBuscarSocio = document.getElementById('txtBuscarSocio');
    const txtSelectFiltro = document.getElementById('selectFiltro');
    const h2BimestreActual = document.getElementById('h2BimestreActual');

    // TABLA
    const tbodySocios = document.getElementById('tbodySocios');
    const listado = crearListado({ crearFila, obtenerMensajeVacio });
    const datosIniciales = leerDatosIniciales();
    let socios = datosIniciales?.socios ?? [];

    // CAMBIOS PROPIOS QUE YA SE VEN EN EL LISTADO PERO TODAVÍA SE ESTÁN GUARDANDO: { ID DEL SOCIO => LO QUE CAMBIÓ }
    const guardando = new Map();

    //                        MODALES

    const modalHistorialCuotas = document.getElementById('modalHistorialCuotas');
    const nombreHistorialSocio = document.getElementById('nombreHistorialSocio');
    const historialIdSocio = document.getElementById('historialIdSocio');
    const historialApellidoSocio = document.getElementById('historialApellidoSocio');
    const historialNombreSocio = document.getElementById('historialNombreSocio');
    const historialDniSocio = document.getElementById('historialDniSocio');
    const historialTelefonoSocio = document.getElementById('historialTelefonoSocio');
    const cantidadCuotasPagadas = document.getElementById('cantidadCuotasPagadas');
    const cantidadCuotasNoPagadas = document.getElementById('cantidadCuotasNoPagadas');
    const tbodyHistorialCuotas = document.getElementById('tbodyHistorialCuotas');
    const filtrosHistorialCuotas = document.querySelectorAll('.filtro_historial');
    let historialCuotas = [];
    let filtroHistorialCuotas = 'todas';
    let versionHistorial = 0;

    const txtInfoSocio = document.querySelectorAll('.dataSocio');
    // MODAL ACCIONES SOCIO
    const modalAccionesSocio = document.getElementById('modalAccionesSocio');
    const txtDniTelefonoSocio = document.querySelectorAll('.dataSocioDniTelefono');
    const btnAbrirModalEstadoPago = document.getElementById('btnModalEstadoPago');
    const btnAbrirModalVisita = document.getElementById('btnModalVisita');
    const tituloNombreSocio = document.querySelectorAll('.tituloNombreSocio');
    let socioElegido = null;

    // MODAL REGISTRAR VISITA
    const modalRegistrarVisita = document.getElementById('modalRegistrarVisita');
    const txtContadorVisitas = document.getElementById('txtContadorVisitas');
    const btnRegistrarVisita = document.getElementById('btnRegistrarVisita');

    // MODAL EDITAR ESTADO PAGO SOCIO
    const modalEditarEstadoPagoSocio = document.getElementById('modalEditarEstadoPagoSocio');
    const txtNumeroCuotaSocio = document.getElementById('txtNumeroCuota');
    const btnGuardarCambios = document.getElementById('btnGuardarCambios');

    // (1) MODAL GENERAR LINK SOCIO
    const btnAbrirModalLinkAcceso = document.getElementById('btnAbrirModalLinkAcceso');
    const modalLinkAcceso = document.getElementById('modalLinkAcceso');
    const selectCobradores = document.getElementById('selectCobradores');
    const btnGenerarLinkAcceso = document.getElementById('btnGenerarLink');
    let cobradores = [];

    // (2) MODAL LINK GENERADO
    const modalLinkGenerado = document.getElementById('modalLinkGenerado');
    const txtCobradorAsignado = document.getElementById('txtCobradorAsignado');
    const txtDNICobrador = document.getElementById('txtDNICobrador');
    const btnCopiar = document.getElementById('btnCopiar');
    const txtToken = document.getElementById('txtToken');
    const txtFechaVencimiento = document.getElementById('txtFechaVencimiento');
    const txtDuracion = document.getElementById('txtDuracion');
    const btnCopiarLink = document.getElementById('btnCopiarLink');

    // PLANILLA PARA IMPRIMIR
    const btnAbrirPlantillaImpresion = document.getElementById('btnGenerarPlantillaImpresion');

    // MODAL SEGUIMIENTO
    const btnAbrirSeguimiento = document.getElementById('btnAbrirSeguimiento');
    const modalSeguimiento = document.getElementById('modalSeguimiento');
    const estadoMapaSeguimiento = document.getElementById('estadoMapaSeguimiento');
    const listaSeguimientos = document.getElementById('listaSeguimientos');
    let mapaSeguimiento = null;
    let intervaloSeguimiento = null;
    let seguimientoInicialAjustado = false;

    // COMPORTAMIENTOS

    txtBuscarSocio.addEventListener('input', () => listado.mostrar(filtrarSocios()));
    txtSelectFiltro.addEventListener('change', () => listado.mostrar(filtrarSocios()));

    tbodySocios.addEventListener('click', (e) => {
        const fila = e.target.closest('tr[data-id]');

        if (!fila) return;

        const socio = socios.find(item => String(item.id) === fila.dataset.id);

        if (e.target.closest('.lapiz')) abrirAccionesSocio(socio);
        else if (e.target.closest('.celda-historial-socio')) abrirHistorialSocio(socio);
    });

    filtrosHistorialCuotas.forEach(boton => {
        boton.addEventListener('click', () => {
            filtroHistorialCuotas = boton.dataset.filtroCuotas;
            filtrosHistorialCuotas.forEach(filtro => filtro.classList.remove('activo'));
            boton.classList.add('activo');
            mostrarHistorialCuotas();
        });
    });

    btnAbrirModalEstadoPago.addEventListener('click', () => {
        closeModal(modalAccionesSocio);
        document.querySelector(`input[name="estadoPago"][value="${estaPagado(socioElegido) ? 'pagado' : 'noPagado'}"]`).checked = true;
        openModal(modalEditarEstadoPagoSocio);
    });

    btnAbrirModalVisita.addEventListener('click', () => {
        closeModal(modalAccionesSocio);
        openModal(modalRegistrarVisita);
    });

    btnGuardarCambios.addEventListener('click', guardarEstadoPago);
    btnRegistrarVisita.addEventListener('click', registrarVisita);

    btnAbrirPlantillaImpresion.addEventListener('click', () => {
        window.location.href = 'plantillaImprecion.php';
    });

    btnAbrirModalLinkAcceso.addEventListener('click', async () => {
        openModal(modalLinkAcceso);

        try {
            await cargarCobradores();
        } catch (error) {
            mostrarModalError('Error al cargar cobradores', error.message);
        }
    });

    btnGenerarLinkAcceso.addEventListener('click', () => guardarConBoton(btnGenerarLinkAcceso, generarLinkAcceso));
    btnCopiar.addEventListener('click', copiarLink);
    btnCopiarLink.addEventListener('click', copiarLink);

    btnAbrirSeguimiento.addEventListener('click', async () => {
        openModal(modalSeguimiento);
        seguimientoInicialAjustado = false;

        try {
            await cargarMapa();
        } catch (error) {
            estadoMapaSeguimiento.textContent = error.message;
            return;
        }

        // SI SE CERRÓ MIENTRAS SE DESCARGABA EL MAPA, NO HAY NADA QUE ACTUALIZAR
        if (!modalSeguimiento.classList.contains('modal--show')) return;

        iniciarMapaSeguimiento();
        intervaloSeguimiento = setInterval(actualizarSeguimientos, 15000);
        await actualizarSeguimientos();
    });

    h2BimestreActual.textContent = `Cobranza: ${obtenerBimestreActual()}`;
    listado.mostrar(filtrarSocios());

    if (datosIniciales) escucharCambios(datosIniciales.marca);

    // SEGUIMIENTO DE COBRADORES

    // EL MAPA SE DESCARGA RECIÉN AL ABRIR EL SEGUIMIENTO, ASÍ COBRANZA NO ESPERA POR ALGO QUE NO SIEMPRE SE USA
    function cargarMapa() {
        if (window.L) return Promise.resolve();

        return new Promise((resolve, reject) => {
            const estilos = document.createElement('link');
            estilos.rel = 'stylesheet';
            estilos.href = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css';
            estilos.integrity = 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';
            estilos.crossOrigin = 'anonymous';

            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js';
            script.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
            script.crossOrigin = 'anonymous';
            script.onload = resolve;
            script.onerror = () => reject(new Error('No se pudo cargar el mapa. Revisá tu conexión a internet y volvé a abrirlo.'));

            document.head.append(estilos, script);
        });
    }

    document.querySelectorAll('.boton_cerrar_seguimiento').forEach(boton => {
        boton.addEventListener('click', cerrarSeguimiento);
    });

    modalSeguimiento.addEventListener('click', evento => {
        if (evento.target === modalSeguimiento) cerrarSeguimiento();
    });

    function cerrarSeguimiento() {
        closeModal(modalSeguimiento);
        if (intervaloSeguimiento !== null) clearInterval(intervaloSeguimiento);
        intervaloSeguimiento = null;
    }

    function iniciarMapaSeguimiento() {
        if (!mapaSeguimiento) {
            mapaSeguimiento = L.map('mapaSeguimiento').setView([-34.61, -58.38], 12);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(mapaSeguimiento);
        }

        setTimeout(() => mapaSeguimiento.invalidateSize(), 100);
    }

    async function actualizarSeguimientos() {
        try {
            const seguimientos = await seguimientoApi.getActivos();
            estadoMapaSeguimiento.textContent = seguimientos.length === 1
                ? '1 cobrador con seguimiento activo'
                : `${seguimientos.length} cobradores con seguimiento activo`;

            listaSeguimientos.innerHTML = '';
            mapaSeguimiento.eachLayer(capa => {
                if (capa instanceof L.Marker || capa instanceof L.Polyline) mapaSeguimiento.removeLayer(capa);
            });

            if (seguimientos.length === 0) {
                seguimientoInicialAjustado = false;
                const vacio = document.createElement('p');
                vacio.className = 'seguimiento-vacio';
                vacio.textContent = 'No hay recorridas activas en este momento.';
                listaSeguimientos.appendChild(vacio);
                return;
            }

            const ubicaciones = [];
            seguimientos.forEach(seguimiento => {
                const puntoActual = [Number(seguimiento.latitud), Number(seguimiento.longitud)];
                ubicaciones.push(puntoActual);

                const marcador = L.marker(puntoActual).addTo(mapaSeguimiento);
                const popup = document.createElement('div');
                const nombre = document.createElement('strong');
                nombre.textContent = `${seguimiento.nombre} ${seguimiento.apellido}`;
                const actualizado = document.createElement('div');
                actualizado.textContent = `Actualizado: ${formatearFechaHora(seguimiento.actualizado_en)}`;
                popup.append(nombre, actualizado);
                marcador.bindPopup(popup);

                const puntosRecorrido = (seguimiento.puntos || []).map(punto => [Number(punto.latitud), Number(punto.longitud)]);
                if (puntosRecorrido.length > 1) {
                    if (puntosRecorrido[puntosRecorrido.length - 1][0] !== puntoActual[0] ||
                        puntosRecorrido[puntosRecorrido.length - 1][1] !== puntoActual[1]) {
                        puntosRecorrido.push(puntoActual);
                    }
                    L.polyline(puntosRecorrido, { color: '#2563eb', weight: 4, opacity: 0.75 }).addTo(mapaSeguimiento);
                }

                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'item-seguimiento';
                const nombreItem = document.createElement('strong');
                nombreItem.textContent = `${seguimiento.nombre} ${seguimiento.apellido}`;
                const horaItem = document.createElement('span');
                horaItem.textContent = `Última ubicación: ${formatearFechaHora(seguimiento.actualizado_en)}`;
                item.append(nombreItem, horaItem);
                item.addEventListener('click', () => {
                    mapaSeguimiento.setView(puntoActual, 16);
                    marcador.openPopup();
                });
                listaSeguimientos.appendChild(item);
            });

            if (!seguimientoInicialAjustado) {
                mapaSeguimiento.fitBounds(L.latLngBounds(ubicaciones).pad(0.2), { maxZoom: 15 });
                seguimientoInicialAjustado = true;
            }
        } catch (error) {
            estadoMapaSeguimiento.textContent = 'No se pudo actualizar el mapa';
            console.error('Error al cargar los seguimientos:', error);
        }
    }

    function formatearFechaHora(fecha) {
        if (!fecha) return 'sin datos';
        const valor = String(fecha).replace(' ', 'T');
        const fechaLocal = new Date(valor);
        return Number.isNaN(fechaLocal.getTime()) ? fecha : fechaLocal.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit' });
    }

    // FUNCIONES

    function openModal(modal) {
        modal.classList.add('modal--show');
    }

    // DEVUELVE false SI YA ESTABA CERRADO, ASÍ UN DOBLE CLIC EN "GUARDAR" NO GUARDA DOS VECES
    function closeModal(modal) {
        const estabaAbierto = modal.classList.contains('modal--show');

        modal.classList.remove('modal--show');

        return estabaAbierto;
    }

    // APLICA JUNTOS EL FILTRO ELEGIDO Y LA BÚSQUEDA
    function filtrarSocios() {
        const filtros = {
            'Pagados': estaPagado,
            'No pagados': socio => !estaPagado(socio),
            'Visitados': socio => socio.cantidadVisitas > 0,
            'No visitados': socio => Number(socio.cantidadVisitas) === 0
        };
        const filtro = filtros[txtSelectFiltro.value];

        return buscarSocios(filtro ? socios.filter(filtro) : socios, txtBuscarSocio.value);
    }

    // SI UN COBRADOR U OTRO ADMINISTRADOR REGISTRA UN PAGO O UNA VISITA, EL LISTADO CAMBIA SOLO
    async function escucharCambios(marca) {
        while (true) {
            try {
                const cambios = await socioApi.esperarCambiosCobranza(marca);

                if (cambios.marca === undefined) throw new Error(cambios.message);

                marca = cambios.marca;

                if (cambios.socios) recibirSocios(cambios.socios);
            } catch {
                // SIN CONEXIÓN: PRUEBA DE NUEVO EN UNOS SEGUNDOS, SIN MOLESTAR CON UN MODAL
                await new Promise(resolve => setTimeout(resolve, 3000));
            }
        }
    }

    // MUESTRA EL LISTADO QUE LLEGÓ DEL SERVIDOR SIN PERDER LA PÁGINA, EL FILTRO NI LA BÚSQUEDA
    function recibirSocios(nuevosSocios) {
        // LO PROPIO QUE SE ESTÁ GUARDANDO SE MANTIENE: ESTE LISTADO PUDO HABER SALIDO DEL SERVIDOR UN INSTANTE ANTES
        nuevosSocios.forEach(socio => Object.assign(socio, guardando.get(socio.id)));

        if (JSON.stringify(nuevosSocios) === JSON.stringify(socios)) return;

        socios = nuevosSocios;
        listado.actualizar(filtrarSocios());
    }

    // MUESTRA EL CAMBIO EN EL ACTO Y LO GUARDA MIENTRAS TANTO. SI NO SE PUDO GUARDAR, VUELVE A COMO ESTABA Y AVISA
    async function guardarAlInstante(idSocio, cambios, guardar, tituloError) {
        const socio = socios.find(item => item.id === idSocio) ?? {};
        const anterior = { ...socio };

        guardando.set(idSocio, cambios);
        Object.assign(socio, cambios);
        listado.actualizar(filtrarSocios());

        try {
            await guardar();
            guardando.delete(idSocio);
        } catch (error) {
            guardando.delete(idSocio);
            Object.assign(socio, anterior);
            listado.actualizar(filtrarSocios());
            mostrarModalError(tituloError, error.message);

            // PUDO FALLAR PORQUE OTRA PERSONA LO CAMBIÓ ANTES: SE TRAE CÓMO QUEDÓ DE VERDAD
            socioApi.obtenerSociosCobranza().then(recibirSocios).catch(() => {});
        }
    }

    function crearFila(socio) {
        const pagado = estaPagado(socio);
        const visitado = socio.cantidadVisitas > 0;
        const celda = (clase, contenido) => `
            <td class="${clase} celda-historial-socio" title="Ver historial de cuotas"><span class="dato-historial-socio">${contenido}</span></td>`;
        const celdaEstado = (clase, activo, textoSi, textoNo, punto) => `
            <td class="${clase} celda-historial-socio" title="Ver historial de cuotas">
                <div class="estado dato-historial-socio">
                    <span class="punto ${activo ? punto : `no-${punto}`}"></span>
                    <span>${activo ? textoSi : textoNo}</span>
                </div>
            </td>`;

        return `
            <tr data-id="${socio.id}">
                ${celda('col-numero', socio.id)}
                ${celda('col-apellido', escaparHtml(socio.apellido))}
                ${celda('col-nombre', escaparHtml(socio.nombre))}
                ${celda('col-dni', socio.dni)}
                ${celda('col-telefono', socio.telefono)}
                ${celdaEstado('col-pago', pagado, 'Pagado', 'No pagado', 'pagado')}
                ${celdaEstado('col-visita', visitado, 'Visitado', 'No visitado', 'visitado')}
                <td class="col-acciones">
                    <button type="button" class="iconoTabla historial celda-historial-socio">
                        <i data-lucide="history"></i>
                        <span>Historial</span>
                    </button>
                    <button type="button" class="iconoTabla lapiz" title="Registrar pago o visita">
                        <i data-lucide="pencil"></i>
                        <span>Pago o visita</span>
                    </button>
                </td>
            </tr>
        `;
    }

    function obtenerMensajeVacio() {
        if (txtBuscarSocio.value.trim() !== '') {
            return {
                titulo: 'No encontramos socios con esa búsqueda',
                detalle: 'Probá con otro dato o elegí el filtro "Todos".'
            };
        }

        if (socios.length > 0) {
            return {
                titulo: 'No hay socios para este filtro',
                detalle: 'Elegí otro filtro para ver más socios.'
            };
        }

        return {
            titulo: 'No hay socios registrados',
            detalle: 'Actualmente no hay socios para mostrar.'
        };
    }

    function abrirAccionesSocio(socio) {
        socioElegido = socio;

        tituloNombreSocio.forEach(titulo => titulo.textContent = `${socio.id} - ${socio.apellido} ${socio.nombre}`);
        txtInfoSocio.forEach(info => info.textContent = `Dirección: ${socio.calle} ${formatearAltura(socio.altura)}`);
        txtDniTelefonoSocio.forEach(dato => dato.textContent = `DNI: ${formatearDNI(socio.dni)} | Teléfono: ${socio.telefono}`);
        txtNumeroCuotaSocio.textContent = `Número de cuota: ${socio.idCuota}`;
        txtContadorVisitas.textContent = socio.cantidadVisitas;

        openModal(modalAccionesSocio);
    }

    function guardarEstadoPago() {
        const { id, idCuota } = socioElegido;
        const pagado = document.querySelector('input[name="estadoPago"]:checked').value === 'pagado';

        if (!closeModal(modalEditarEstadoPagoSocio) || pagado === estaPagado(socioElegido)) return;

        guardarAlInstante(id, { estadoCuota: pagado ? 1 : 0 }, () => pagosApi.registerPago(idCuota, pagado), 'Error al actualizar el pago');
    }

    function registrarVisita() {
        const { id, idCuota, cantidadVisitas } = socioElegido;

        if (!closeModal(modalRegistrarVisita)) return;

        guardarAlInstante(id, { cantidadVisitas: Number(cantidadVisitas) + 1 }, () => visitaApi.createVisita(idCuota), 'Error al registrar la visita');
    }

    async function cargarCobradores() {
        cobradores = await userApi.getUsuarios('Cobrador');

        selectCobradores.innerHTML = '';
        selectCobradores.add(new Option('Seleccione un usuario', ''));

        cobradores.forEach(cobrador => {
            selectCobradores.add(new Option(`${cobrador.nombre} ${cobrador.apellido}`, cobrador.id));
        });
    }

    async function generarLinkAcceso() {
        const cobrador = cobradores.find(item => String(item.id) === selectCobradores.value);
        const duracionToken = Number(document.getElementById('txtTempo').value);

        if (!cobrador) {
            mostrarModalError('Falta elegir el cobrador', 'Seleccioná a quién le vas a enviar el link.');
            selectCobradores.focus();
            return;
        }

        try {
            const { linkAcceso } = await linkAccesoApi.registerLinkAcceso(cobrador.id, duracionToken);

            txtCobradorAsignado.textContent = `${cobrador.nombre} ${cobrador.apellido}`;
            txtDNICobrador.textContent = `DNI: ${formatearDNI(cobrador.dni)}`;
            txtToken.value = linkAcceso.url;
            txtFechaVencimiento.textContent = `${formatearFecha(linkAcceso.fecha_vencimiento)} a las ${linkAcceso.fecha_vencimiento.substring(11, 16)} hs`;
            txtDuracion.textContent = `${linkAcceso.duracionToken} horas`;

            closeModal(modalLinkAcceso);
            openModal(modalLinkGenerado);
        } catch (error) {
            mostrarModalError('Error al generar el link', error.message);
        }
    }

    async function copiarLink() {
        try {
            await navigator.clipboard.writeText(txtToken.value);

            btnCopiarLink.textContent = '¡Copiado!';
            setTimeout(() => btnCopiarLink.textContent = 'Copiar link', 2000);
        } catch (error) {
            mostrarModalError('Error al copiar', 'No se pudo copiar el link de acceso.');
        }
    }

    async function abrirHistorialSocio(socio) {
        const versionActual = ++versionHistorial;
        historialCuotas = [];
        historialIdSocio.textContent = socio.id;
        historialApellidoSocio.textContent = socio.apellido;
        historialNombreSocio.textContent = socio.nombre;
        historialDniSocio.textContent = formatearDNI(socio.dni);
        historialTelefonoSocio.textContent = socio.telefono;
        nombreHistorialSocio.textContent = `${socio.apellido} ${socio.nombre}`;
        cantidadCuotasPagadas.textContent = '0';
        cantidadCuotasNoPagadas.textContent = '0';
        tbodyHistorialCuotas.innerHTML = '<tr><td colspan="4">Cargando historial...</td></tr>';
        filtroHistorialCuotas = 'todas';
        filtrosHistorialCuotas.forEach(filtro => filtro.classList.toggle('activo', filtro.dataset.filtroCuotas === 'todas'));
        filtrosHistorialCuotas.forEach(filtro => filtro.disabled = true);
        openModal(modalHistorialCuotas);

        try {
            const cuotas = await cuotasApi.getHistorialCuotasSocio(socio.id);
            if (versionActual !== versionHistorial) return;

            historialCuotas = Array.isArray(cuotas) ? cuotas : [];
            cantidadCuotasPagadas.textContent = historialCuotas.filter(cuota => Number(cuota.estado) === 1).length;
            cantidadCuotasNoPagadas.textContent = historialCuotas.filter(cuota => Number(cuota.estado) !== 1).length;
            filtrosHistorialCuotas.forEach(filtro => filtro.disabled = false);
            mostrarHistorialCuotas();
        } catch (error) {
            if (versionActual !== versionHistorial) return;

            tbodyHistorialCuotas.innerHTML = '';
            const fila = document.createElement('tr');
            const celda = document.createElement('td');
            celda.colSpan = 4;
            celda.textContent = error.message;
            fila.appendChild(celda);
            tbodyHistorialCuotas.appendChild(fila);
        }
    }

    function mostrarHistorialCuotas() {
        const cuotasMostrar = historialCuotas.filter(cuota => {
            if (filtroHistorialCuotas === 'pagadas') return Number(cuota.estado) === 1;
            if (filtroHistorialCuotas === 'no-pagadas') return Number(cuota.estado) !== 1;
            return true;
        });

        tbodyHistorialCuotas.innerHTML = '';

        if (cuotasMostrar.length === 0) {
            const fila = document.createElement('tr');
            const celda = document.createElement('td');
            celda.colSpan = 4;
            celda.textContent = historialCuotas.length === 0
                ? 'Este socio todavía no tiene cuotas registradas.'
                : 'No hay cuotas para este filtro.';
            fila.appendChild(celda);
            tbodyHistorialCuotas.appendChild(fila);
            return;
        }

        cuotasMostrar.forEach(cuota => {
            const pagada = Number(cuota.estado) === 1;
            const fila = document.createElement('tr');
            const periodo = document.createElement('td');
            const vencimiento = document.createElement('td');
            const estado = document.createElement('td');
            const fechaPago = document.createElement('td');

            periodo.textContent = cuota.periodo || '—';
            vencimiento.textContent = formatearFecha(cuota.fecha_vencimiento);
            estado.textContent = pagada ? 'Pagada' : 'No pagada';
            estado.className = pagada ? 'estado-historial pagada' : 'estado-historial no-pagada';
            fechaPago.textContent = pagada ? formatearFecha(cuota.fecha_pago) : '—';

            fila.append(periodo, vencimiento, estado, fechaPago);
            tbodyHistorialCuotas.appendChild(fila);
        });
    }

    function formatearFecha(fecha) {
        if (!fecha) return '—';

        const partes = String(fecha).substring(0, 10).split('-');
        return partes.length === 3 ? `${partes[2]}/${partes[1]}/${partes[0]}` : fecha;
    }
}
