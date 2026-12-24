import { SocioApi } from "../api/SociosApi.js";
import { CuotasApi } from "../api/CuotasApi.js";
import { PagosApi } from "../api/PagosApi.js";
import { LinkAccesoApi } from "../api/LinkAccesoApi.js";
import { UserApi } from "../api/UsuariosApi.js";
import { VisitaApi } from "../api/VisitaApi.js";
import { SeguimientoCobradorApi } from "../api/SeguimientoCobradorApi.js";
import {mostrarModalExito, mostrarModalError} from "./ModalExitoYErrorController.js";

document.addEventListener('DOMContentLoaded', iniciarCobranza);

function iniciarCobranza() {
    lucide.createIcons();

    // VARIABLES

    // INSTANCIAS DE CLASES
    const socioApi = new SocioApi();
    const cuotasApi = new CuotasApi();
    const pagosApi = new PagosApi();
    const linkAccesoApi = new LinkAccesoApi();
    const userApi = new UserApi();
    const visitaApi = new VisitaApi()
    const seguimientoApi = new SeguimientoCobradorApi();

    //                      PANTALLA MAIN

    // FILTRO
    let txtBuscarSocio = document.getElementById('txtBuscarSocio');
    const btnBuscarSocio = document.getElementById('btnBuscarSocio');
    const txtSelectFiltro = document.getElementById('selectFiltro');
    const h2BimestreActual = document.getElementById('h2BimestreActual');

    // TABLA
    const tbodySocios = document.getElementById('tbodySocios');
    let socios = [];
    let sociosFiltrados = [];
    let paginaActual = 1;
    const sociosPorPagina = 10;
    const visitasCache = new Map();
    let versionRender = 0;
    const contenedorPaginas = document.getElementById('contenedorPaginas');
    const btnAnterior = document.getElementById("btnAnterior");
    const btnSiguiente = document.getElementById("btnSiguiente");
    const tituloCantiadSocios = document.getElementById('tituloCantiadSocios');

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

    // (1) MODAL GENERAR LINK SOCIO
    const btnAbrirModalLinkAcceso = document.getElementById('btnAbrirModalLinkAcceso');
    const modalLinkAcceso = document.getElementById('modalLinkAcceso');
    const selectCobradores = document.getElementById('selectCobradores');
    let datosLinkGenerado = null;
    const btnGenerarLinkAcceso = document.getElementById('btnGenerarLink');

    // (2) MODAL CARGA LINK
    const modalCargaLink = document.getElementById('modalCargaLink');  
    
    // (3) MODAL LINK GENERADO
    const modalLinkGenerado = document.getElementById('modalLinkGenerado');
    const txtCobradorAsignado = document.getElementById('txtCobradorAsignado');
    const txtDNICobrador = document.getElementById('txtDNICobrador');
    const btnCopiar = document.getElementById('btnCopiar');
    const txtToken = document.getElementById('txtToken');
    const txtFechaVencimiento = document.getElementById('txtFechaVencimiento');
    const txtDuracion = document.getElementById('txtDuracion');
    const btnCopiarLink = document.getElementById('btnCopiarLink');

    // MODAL PANTALLA DE IMPRESIÓN
    const btnAbrirPnatallaPLantillaImpresion = document.getElementById('btnGenerarPlantillaImpresion');
    const btnAbrirSeguimiento = document.getElementById('btnAbrirSeguimiento');
    const modalSeguimiento = document.getElementById('modalSeguimiento');
    const estadoMapaSeguimiento = document.getElementById('estadoMapaSeguimiento');
    const listaSeguimientos = document.getElementById('listaSeguimientos');
    let mapaSeguimiento = null;
    let intervaloSeguimiento = null;
    let seguimientoInicialAjustado = false;

    // COMPORTAMIENTOS

    txtBuscarSocio.addEventListener('input', (e) => {
        let texto = txtBuscarSocio.value.trim();

        filtrarSocios(texto);
    });

    txtSelectFiltro.addEventListener('change', async () => {
        await filtrarSociosPorFiltro(txtSelectFiltro.value);
    });

    filtrosHistorialCuotas.forEach(boton => {
        boton.addEventListener('click', () => {
            filtroHistorialCuotas = boton.dataset.filtroCuotas;
            filtrosHistorialCuotas.forEach(filtro => filtro.classList.remove('activo'));
            boton.classList.add('activo');
            mostrarHistorialCuotas();
        });
    });

    btnAbrirModalLinkAcceso.addEventListener('click', async () => {
        openModal(modalLinkAcceso);

        try {
            await cargarCobradores();
        } catch (error) {
            mostrarModalError(
                'Error al cargar cobradores',
                error.message
            );
        }
    });

    btnAbrirPnatallaPLantillaImpresion.addEventListener('click', () => {
        window.location.href = 'plantillaImprecion.php';
    });

    btnAbrirSeguimiento.addEventListener('click', async () => {
        openModal(modalSeguimiento);
        seguimientoInicialAjustado = false;
        iniciarMapaSeguimiento();
        await actualizarSeguimientos();
        intervaloSeguimiento = setInterval(actualizarSeguimientos, 15000);
    });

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

    tbodySocios.addEventListener('click', async (e) => {
        const botonEditar = e.target.closest('.lapiz');
        const celdaHistorial = e.target.closest('.celda-historial-socio');
        const fila = e.target.closest('tr');

        if (!fila || !fila.dataset.id) return;

        const socio = socios.find(item => Number(item.id) === Number(fila.dataset.id));
        if (!socio) return;

        if (botonEditar) {
            idCuota = parseInt(fila.dataset.idCuota);
            txtNumeroCuotaSocio.textContent = `Número de cuota: ${idCuota}`;

            for (let j = 0; j < txtInfoSocio.length; j++) {
                tituloNombreSocio[j].textContent = `${socio.id} - ${socio.apellido} ${socio.nombre}`;
                txtInfoSocio[j].textContent = `Dirección: ${socio.calle} ${socio.altura}`;
            }

            for (let x = 0; x < txtDniTelefonoSocio.length; x++) {
                txtDniTelefonoSocio[x].textContent = `DNI: ${formatearDNI(socio.dni)} | Teléfono: ${socio.telefono}`;
            }

            estadoOriginalPago = Number(socio.estadoCuota) === 1 ? 'pagado' : 'noPagado';
            txtContadorVisitas.textContent = await obtenerCantidadVisitasPorCuota(idCuota);
            openModal(modalAccionesSocio);
            return;
        }

        if (celdaHistorial) {
            await abrirHistorialSocio(socio);
        }
    });

    btnAnterior.addEventListener('click', () => {
        if (paginaActual > 1) {
            paginaActual--;

            mostrarPagina();
            crearPaginacion();
        }
    });

    btnSiguiente.addEventListener('click', () => {
        const totalPaginas = Math.ceil(sociosFiltrados.length / sociosPorPagina);

        if (paginaActual < totalPaginas) {
            paginaActual++;

            mostrarPagina();
            crearPaginacion();
        }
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

            mostrarModalExito("Visita registrada", visitaCreada.message);
            closeModal(modalRegistrarVisita);

            visitasCache.delete(idCuota);

            mostrarPagina();
            crearPaginacion();

        } catch (error) {
            mostrarModalError("Error al registrar la visita", error.message);
        }
    });

    btnGenerarLinkAcceso.addEventListener('click', async () => {
        const idCobrador = Number(document.getElementById('selectCobradores').value);
        const duracionToken = Number(document.getElementById('txtTempo').value);

        if (!idCobrador || idCobrador <= 0) {
            alert('Se debe asignar a un cobrador.');
            return;
        }

        if (!duracionToken || duracionToken <= 0) {
            alert('El enlace de acceso requiere una duración.');
            return;
        }

        openModal(modalCargaLink);

        const promesaLink = generarLinkAcceso(idCobrador, duracionToken);
        const promesaCarga = iniciarCarga();

        const [linkAcceso] = await Promise.all([
            promesaLink,
            promesaCarga
        ]);

        if (!linkAcceso) {
            return;
        }

        datosLinkGenerado = linkAcceso;

        openModal(modalLinkGenerado);

        completarDatosLinkGenerado();
    });

    btnCopiar.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(txtToken.value);
            mostrarModalExito('Link copiado', 'El link de acceso se copió correctamente.');
        } catch (error) {
            mostrarModalError('Error al copiar', 'No se pudo copiar el link de acceso.');
        }
    });

    btnCopiarLink.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(txtToken.value);
            mostrarModalExito('Link copiado', 'El link de acceso se copió correctamente.');
        } catch (error) {
            mostrarModalError('Error al copiar', 'No se pudo copiar el link de acceso.');
        }
    });

    // FUNCIONES

    function openModal(modal) {
        modal.classList.add('modal--show');
    }

    function closeModal(modal) {
        modal.classList.remove('modal--show');
    }

    async function cargarSocios() {
        socios = await socioApi.obtenerSociosCobranza();
        socios = Array.isArray(socios) ? socios : [];

        sociosFiltrados = socios;
        paginaActual = 1;

        mostrarPagina();
        crearPaginacion();
    }

    async function cargarCobradores() {
        const cobradoresActualizados = await userApi.getUsuarios('Cobrador');

        selectCobradores.innerHTML = '';

        const opcionInicial = document.createElement('option');

        opcionInicial.value = '';
        opcionInicial.textContent = 'Seleccione un usuario';

        selectCobradores.appendChild(opcionInicial);

        cobradoresActualizados.forEach(cobrador => {

            const option = document.createElement('option');

            option.value = cobrador.id;
            option.textContent = cobrador.nombre + ' ' + cobrador.apellido;

            selectCobradores.appendChild(option);

        });
    }

    async function mostrarPagina() {
        const versionActual = ++versionRender;

        const inicio = (paginaActual - 1) * sociosPorPagina;
        const fin = inicio + sociosPorPagina;

        const sociosPagina = sociosFiltrados.slice(inicio, fin);

        if (sociosPagina.length === 0) {
            tbodySocios.innerHTML = `
                <tr>
                    <td colspan="10" class="mensaje-sin-socios">
                        <div class="sin-socios-contenido">
                            <div class="sin-socios-icono">
                                <i data-lucide="users-round"></i>
                            </div>

                            <h3>No hay socios registrados</h3>

                            <p>
                                Actualmente no hay socios para mostrar.
                            </p>
                        </div>
                    </td>
                </tr>
            `;

            tituloCantiadSocios.style.display = 'none';
            btnAnterior.style.display = 'none';
            btnSiguiente.style.display = 'none';

            lucide.createIcons();
            return;
        }
        tituloCantiadSocios.style.display = 'flex';
        btnAnterior.style.display = 'flex';
        btnSiguiente.style.display = 'flex';

        const cantidadesVisitas = await Promise.all(sociosPagina.map(
            socio => obtenerCantidadVisitasPorCuota(socio.idCuota)
        ));

        if (versionActual !== versionRender) {
            return;
        }

        let filas = '';

        for (let i = 0; i < sociosPagina.length; i++) {

            let estadoCuota = 'no-pagado';
            let textoEstadoCuota = 'No pagado';
            let estadoVisita = 'no-visitado';
            let textoEstadoVisita = 'No visitado';

            const visitasCuota = cantidadesVisitas[i];

            if (Number(sociosPagina[i].estadoCuota) === 1) {
                estadoCuota = 'pagado';
                textoEstadoCuota = 'Pagado';
            }

            if (visitasCuota >= 1) {
                estadoVisita = 'visitado';
                textoEstadoVisita = 'Visitado';
            }

            filas += `
                <tr 
                    data-id="${sociosPagina[i].id}" 
                    data-id-cuota="${sociosPagina[i].idCuota}"
                >
                    <td class="celda-historial-socio" title="Ver historial de cuotas"><span class="dato-historial-socio">${sociosPagina[i].id}</span></td>
                    <td class="celda-historial-socio" title="Ver historial de cuotas"><span class="dato-historial-socio">${sociosPagina[i].apellido}</span></td>
                    <td class="celda-historial-socio" title="Ver historial de cuotas"><span class="dato-historial-socio">${sociosPagina[i].nombre}</span></td>
                    <td class="celda-historial-socio" title="Ver historial de cuotas"><span class="dato-historial-socio">${sociosPagina[i].dni}</span></td>
                    <td class="celda-historial-socio" title="Ver historial de cuotas"><span class="dato-historial-socio">${sociosPagina[i].telefono}</span></td>

                    <td class="celda-historial-socio" title="Ver historial de cuotas">
                        <div class="estado dato-historial-socio">
                            <span class="punto ${estadoCuota}"></span>
                            <span>${textoEstadoCuota}</span>
                        </div>
                    </td>

                    <td class="celda-historial-socio" title="Ver historial de cuotas">
                        <div class="estado dato-historial-socio">
                            <span class="punto ${estadoVisita}"></span>
                            <span>${textoEstadoVisita}</span>
                        </div>
                    </td>

                    <td>
                        <i 
                            data-lucide="pencil" 
                            class="iconoTabla lapiz"
                        ></i>
                    </td>
                </tr>
            `;
        }

        tbodySocios.innerHTML = filas;
        tituloCantiadSocios.textContent = `Mostrando 1 a 10 de ${sociosFiltrados.length} socios`;
        lucide.createIcons();
    }

    function crearPaginacion() {
        contenedorPaginas.innerHTML = "";

        const totalPaginas = Math.ceil(sociosFiltrados.length / sociosPorPagina);

        function agregarBoton(numero) {
            const boton = document.createElement('button');

            boton.classList.add('btnPagina');
            boton.textContent = numero;

            if (numero === paginaActual) {
                boton.classList.add('paginaActiva');
            }

            boton.addEventListener('click', () => {
                paginaActual = numero;

                mostrarPagina();
                crearPaginacion();
            });

            contenedorPaginas.appendChild(boton);
        }

        function agregarPuntos() {
            const puntos = document.createElement('span');

            puntos.textContent = '...';
            puntos.classList.add('puntosPaginacion');

            contenedorPaginas.appendChild(puntos);
        }

        // Si hay pocas páginas, mostramos todas
        if (totalPaginas <= 7) {
            for (let i = 1; i <= totalPaginas; i++) {
                agregarBoton(i);
            }

            return;
        }

        // SI ESTAMOS CERCA DEL PRINCIPIO
        if (paginaActual <= 3) {

            agregarBoton(1);
            agregarBoton(2);
            agregarBoton(3);
            agregarBoton(4);

            agregarPuntos();

            agregarBoton(totalPaginas);
        }   

        // SI ESTAMOS EN EL MEDIO
        else if (paginaActual < totalPaginas - 2) {
            agregarBoton(1);

            agregarPuntos();

            agregarBoton(paginaActual - 1);
            agregarBoton(paginaActual);
            agregarBoton(paginaActual + 1);

            agregarPuntos();

            agregarBoton(totalPaginas);
        }

        // SI ESTAMOS CERCA DEL FINAL
        else {
            agregarBoton(1);

            agregarPuntos();

            agregarBoton(totalPaginas - 3);
            agregarBoton(totalPaginas - 2);
            agregarBoton(totalPaginas - 1);
            agregarBoton(totalPaginas);
        }
    }

    function filtrarSocios(texto) {
        texto = texto.toLowerCase();

        if (texto === '') {
            sociosFiltrados = socios;
        }
        else {
            sociosFiltrados = socios.filter(socio => {
                const nombreCompleto = `${socio.nombre} ${socio.apellido}`.toLowerCase();
                const dni = socio.dni.toString();

                return nombreCompleto.includes(texto) || dni.includes(texto);
            });
        }

        paginaActual = 1;

        mostrarPagina();
        crearPaginacion();
    }

    async function filtrarSociosPorFiltro(filtro) {
        paginaActual = 1;

        if (filtro === 'Filtros') {
            sociosFiltrados = socios;

            mostrarPagina();
            crearPaginacion();
            return;
        }

        if (filtro === 'Visitados' || filtro === 'No visitados') {
            await cargarVisitasDeTodosLosSocios();
        }

        switch (filtro) {
            case 'Pagados':
                sociosFiltrados = socios.filter(socio => Number(socio.estadoCuota) === 1);
                break;

            case 'No pagados':
                sociosFiltrados = socios.filter(socio => Number(socio.estadoCuota) === 0);
                break;

            case 'Visitados':
                sociosFiltrados = socios.filter(socio => visitasCache.get(socio.idCuota) >= 1);
                break;

            case 'No visitados':
                sociosFiltrados = socios.filter(socio => !visitasCache.get(socio.idCuota) ||
                                visitasCache.get(socio.idCuota) === 0);
                break;

            default:
                sociosFiltrados = socios;
                break;
        }

        mostrarPagina();
        crearPaginacion();
    }

    async function generarLinkAcceso(_idCobrador, _duracionToken) {
        try {
            const linkAcceso = await linkAccesoApi.registerLinkAcceso(_idCobrador, _duracionToken);
            closeModal(modalLinkAcceso);

            return linkAcceso;

        } catch (error) {
            mostrarModalError("Error al generar el link", error.message);
            return null;
        }
    }

    function iniciarCarga() {
        const barra = document.querySelector('.progreso_carga');
        const porcentajeTexto = document.getElementById('porcentajeCarga');

        barra.style.transition = 'none';
        barra.style.width = '0%';
        porcentajeTexto.textContent = '0%';

        barra.offsetWidth;

        barra.style.transition = 'width 0.05s linear';

        return new Promise(resolve => {
            let progreso = 0;
            const intervalo = setInterval(() => {
                progreso++;

                barra.style.width = `${progreso}%`;
                porcentajeTexto.textContent = `${progreso}%`;

                if (progreso >= 100) {
                    clearInterval(intervalo);
                    closeModal(modalCargaLink);

                    resolve();
                }
            }, 20);
        });
    }

    async function completarDatosLinkGenerado() {
        const cobrador = await userApi.getUsuarioById(datosLinkGenerado.linkAcceso.destinado_a, 'Cobrador');
        txtCobradorAsignado.textContent = `${cobrador.nombre} ${cobrador.apellido}`;
        txtDNICobrador.textContent = `DNI: ${formatearDNI(cobrador.dni)}`;
        txtToken.value = `${datosLinkGenerado.linkAcceso.url}`;
        txtFechaVencimiento.textContent = `${datosLinkGenerado.linkAcceso.fecha_vencimiento}`;
        txtDuracion.textContent = `${datosLinkGenerado.linkAcceso.duracionToken} horas`;
    }

    function formatearDNI(dni) {
        return new Intl.NumberFormat('es-AR').format(dni);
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

    async function cargarVisitasDeTodosLosSocios() {
        const sociosSinCache = socios.filter(
            socio => !visitasCache.has(socio.idCuota)
        );

        await Promise.all(
            sociosSinCache.map(async socio => {
                await obtenerCantidadVisitasPorCuota(socio.idCuota);
            })
        );
    }

    async function obtenerCantidadVisitasPorCuota(_idCuota) {
        if (visitasCache.has(_idCuota)) {
            return visitasCache.get(_idCuota);
        }

        const visitas = await visitaApi.getCantidadVisitas(_idCuota);
        visitasCache.set(_idCuota, visitas);

        return visitas;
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

        h2BimestreActual.textContent = `Cobranza: ${meses[mesActual]} - ${meses[mesProximo]}`;
    }

    obtenerBimestreActual();
    cargarSocios();
}
