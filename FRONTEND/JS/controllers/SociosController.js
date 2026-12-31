import { SocioApi } from "../api/SociosApi.js";
import { mostrarModalError } from "./ModalErrorController.js";
import { leerDatosIniciales } from "../utils/datosIniciales.js";
import { guardarConBoton } from "../utils/botones.js";
import { crearListado } from "../utils/listado.js";
import { buscarSocios, crearCeldasSocio, formatearAltura, formatearDNI, ordenarSocios } from "../utils/sociosUtils.js";

iniciarSocios();

function iniciarSocios() {
    // VARIABLES

    // CLASE SocioApi
    const socioApi = new SocioApi();

    // MODALES
    const modalAltaSocio = document.getElementById('modalAltaSocio');
    const modalEditarSocio = document.getElementById('modalEditarSocio');
    const modalEliminarSocio = document.getElementById('modalEliminarSocio');

    // BOTONES
    const btnNuevoSocio = document.getElementById('btnNuevoSocio');
    const btnDarDeAltaSocio = document.getElementById('btnDarDeAltaSocio');
    const btnEditarSocio = document.getElementById('btnEditarSocio');
    const btnEliminarSocio = document.getElementById('btnEliminarSocio');

    // TABLA
    const tbodySocios = document.getElementById('tbodySocios');
    const listado = crearListado({ crearFila, obtenerMensajeVacio });
    let socios = leerDatosIniciales() ?? [];

    // FILTRO
    const txtBuscarSocio = document.getElementById('txtBuscarSocio');
    const txtSelectFiltro = document.getElementById('selectFiltro');

    // VARIABLES DE ALTA SOCIO
    const txtApellidoAlta = document.getElementById('txtApellidoSocioAlta');
    const txtNombreAlta = document.getElementById('txtNombreSocioAlta');
    const txtDniAlta = document.getElementById('txtDniSocioAlta');
    const txtTelefonoAlta = document.getElementById('txtTelefonoSocioAlta');
    const txtBarrioAlta = document.getElementById('txtBarrioSocioAlta');
    const txtCalleAlta = document.getElementById('txtCalleSocioAlta');
    const txtAlturaAlta = document.getElementById('txtAlturaSocioAlta');
    const camposAlta = [txtNombreAlta, txtApellidoAlta, txtDniAlta, txtTelefonoAlta, txtBarrioAlta, txtCalleAlta, txtAlturaAlta];

    // VARIABLES DE EDITAR SOCIO
    const txtIdSocioEditar = document.getElementById('txtIdSocioEditar');
    const txtApellidoEditar = document.getElementById('txtApellidoSocioEditar');
    const txtNombreEditar = document.getElementById('txtNombreSocioEditar');
    const txtDniEditar = document.getElementById('txtDniSocioEditar');
    const txtTelefonoEditar = document.getElementById('txtTelefonoSocioEditar');
    const txtBarrioEditar = document.getElementById('txtBarrioSocioEditar');
    const txtCalleEditar = document.getElementById('txtCalleSocioEditar');
    const txtAlturaEditar = document.getElementById('txtAlturaSocioEditar');
    const txtPeriodoEditar = document.getElementById('txtPeriodoSocioEditar');
    const camposEditar = [txtNombreEditar, txtApellidoEditar, txtDniEditar, txtTelefonoEditar, txtBarrioEditar, txtCalleEditar, txtAlturaEditar];
    let datosOriginales = [];

    // ID PARA ELIMINAR SOCIO
    let idEliminar = '';
    const nombreSocioEliminar = document.getElementById('nombreSocioEliminar');
    const dniSocioEliminar = document.getElementById('dniSocioEliminar');

    // COMPORTAMIENTOS

    txtBuscarSocio.addEventListener('input', () => listado.mostrar(filtrarSocios()));
    txtSelectFiltro.addEventListener('change', () => listado.mostrar(filtrarSocios()));

    btnNuevoSocio.addEventListener('click', () => openModal(modalAltaSocio));

    btnDarDeAltaSocio.addEventListener('click', () => guardarConBoton(btnDarDeAltaSocio, darDeAltaSocio));
    btnEditarSocio.addEventListener('click', () => guardarConBoton(btnEditarSocio, editarSocio));
    btnEliminarSocio.addEventListener('click', eliminarSocio);

    tbodySocios.addEventListener('click', (e) => {
        const fila = e.target.closest('tr[data-id]');

        if (!fila) return;

        const socio = socios.find(item => String(item.id) === fila.dataset.id);

        if (e.target.closest('.lapiz')) abrirEditarSocio(socio);
        if (e.target.closest('.tacho')) abrirEliminarSocio(socio);
    });

    listado.mostrar(filtrarSocios());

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

    // APLICA JUNTOS EL ORDEN ELEGIDO Y LA BÚSQUEDA
    function filtrarSocios() {
        return buscarSocios(ordenarSocios(socios, txtSelectFiltro.value), txtBuscarSocio.value);
    }

    // SI ALGO FALLÓ PUDO SER PORQUE OTRA PERSONA LO CAMBIÓ ANTES: SE TRAE CÓMO QUEDÓ DE VERDAD
    async function traerSocios() {
        try {
            socios = await socioApi.obtenerSocios();
            listado.actualizar(filtrarSocios());
        } catch (error) {
            console.error('No se pudo actualizar el listado:', error.message);
        }
    }

    // PONE EN EL LISTADO AL SOCIO QUE SE ACABA DE GUARDAR, EN EL LUGAR QUE LE TOCA POR APELLIDO Y NOMBRE
    function ponerEnListado(socio) {
        socios = [...socios.filter(item => item.id !== socio.id), socio].sort((a, b) =>
            a.apellido.localeCompare(b.apellido, 'es') || a.nombre.localeCompare(b.nombre, 'es')
        );

        listado.actualizar(filtrarSocios(), socio.id);
    }

    function abrirEditarSocio(socio) {
        txtIdSocioEditar.value = socio.id;
        txtApellidoEditar.value = socio.apellido;
        txtNombreEditar.value = socio.nombre;
        txtDniEditar.value = socio.dni;
        txtTelefonoEditar.value = socio.telefono;
        txtBarrioEditar.value = socio.barrio;
        txtCalleEditar.value = socio.calle;
        txtAlturaEditar.value = formatearAltura(socio.altura);
        txtPeriodoEditar.value = socio.titulo;

        datosOriginales = camposEditar.map(campo => campo.value);
        openModal(modalEditarSocio);
    }

    function abrirEliminarSocio(socio) {
        idEliminar = socio.id;
        nombreSocioEliminar.textContent = `Nº ${socio.id} - ${socio.apellido} ${socio.nombre}`;
        dniSocioEliminar.textContent = `DNI: ${formatearDNI(socio.dni)}`;
        openModal(modalEliminarSocio);
    }

    async function darDeAltaSocio() {
        if (!validarCampos(...camposAlta)) return;

        try {
            const { socio } = await socioApi.darDeAltaSocio(...camposAlta.map(campo => campo.value));

            closeModal(modalAltaSocio);
            camposAlta.forEach(campo => campo.value = '');

            // SI HABÍA UNA BÚSQUEDA ESCRITA, EL SOCIO NUEVO PODRÍA NO VERSE
            txtBuscarSocio.value = '';
            ponerEnListado(socio);
            listado.resaltar(socio.id);
        } catch (error) {
            mostrarModalError('Error al crear el socio', error.message);
        }
    }

    async function editarSocio() {
        if (!validarCampos(...camposEditar)) return;

        // SI NO CAMBIÓ NADA NO HAY QUÉ GUARDAR
        if (camposEditar.every((campo, i) => campo.value === datosOriginales[i])) {
            closeModal(modalEditarSocio);
            return;
        }

        try {
            const { socio } = await socioApi.editarSocio(txtIdSocioEditar.value, ...camposEditar.map(campo => campo.value));

            closeModal(modalEditarSocio);
            ponerEnListado(socio);
        } catch (error) {
            mostrarModalError('Error al editar el socio', error.message);
        }
    }

    // SALE DEL LISTADO EN EL ACTO Y SE GUARDA MIENTRAS TANTO. SI NO SE PUDO GUARDAR, VUELVE A APARECER Y AVISA
    async function eliminarSocio() {
        const id = idEliminar;
        const socio = socios.find(item => item.id === id);

        if (!closeModal(modalEliminarSocio)) return;

        socios = socios.filter(item => item !== socio);
        listado.actualizar(filtrarSocios());

        try {
            await socioApi.eliminarSocio(id);
        } catch (error) {
            ponerEnListado(socio);
            mostrarModalError('Error al dar de baja el socio', error.message);
            traerSocios();
        }
    }

    function crearFila(socio) {
        return `
            <tr data-id="${socio.id}">
                ${crearCeldasSocio(socio)}
                <td class="col-acciones">
                    <button type="button" class="iconoTabla lapiz" title="Editar">
                        <i data-lucide="pencil"></i>
                        <span>Editar</span>
                    </button><button type="button" class="iconoTabla tacho" title="Dar de baja">
                        <i data-lucide="trash-2"></i>
                        <span>Dar de baja</span>
                    </button>
                </td>
            </tr>
        `;
    }

    function obtenerMensajeVacio() {
        if (txtBuscarSocio.value.trim() !== '') {
            return {
                titulo: 'No encontramos socios con esa búsqueda',
                detalle: 'Probá con otro dato: apellido, nombre, DNI, teléfono o dirección.'
            };
        }

        return {
            titulo: 'No hay socios registrados',
            detalle: 'Cargá el primero con el botón "Nuevo socio".'
        };
    }

    function validarCampos(nombre, apellido, dni, telefono, barrio, calle, altura) {

    // LETRAS DE CUALQUIER IDIOMA, Y TAMBIÉN D'Angelo, Pérez-Gómez O Ma. Elena
    const formatoNombre = /^\p{L}[\p{L}\s'’.-]*$/u;

    const apellidoLimpio = apellido.value.trim();

    if (apellidoLimpio === '') {
        mostrarModalError(
            'Dato obligatorio',
            'El apellido del socio es obligatorio.'
        );

        apellido.focus();
        return false;
    }

    if (!formatoNombre.test(apellidoLimpio)) {
        mostrarModalError(
            'Dato inválido',
            'El apellido solo puede contener letras, espacios, puntos, apóstrofos y guiones.'
        );

        apellido.focus();
        return false;
    }

    const nombreLimpio = nombre.value.trim();

    if (nombreLimpio === '') {
        mostrarModalError(
            'Dato obligatorio',
            'El nombre del socio es obligatorio.'
        );

        nombre.focus();
        return false;
    }

    if (!formatoNombre.test(nombreLimpio)) {
        mostrarModalError(
            'Dato inválido',
            'El nombre solo puede contener letras, espacios, puntos, apóstrofos y guiones.'
        );

        nombre.focus();
        return false;
    }

    const dniLimpio = dni.value.trim();

    if (dniLimpio === '') {
        mostrarModalError(
            'Dato obligatorio',
            'El DNI del socio es obligatorio.'
        );

        dni.focus();
        return false;
    }

    if (dniLimpio <= -1) {
        mostrarModalError(
            'Dato inválido',
            'El DNI no puede ser negativo.'
        );

        dni.focus();
        return false;
    }

    if (!/^\d+$/.test(dniLimpio)) {
        mostrarModalError(
            'Dato inválido',
            'El DNI solo puede contener números.'
        );

        dni.focus();
        return false;
    }

    if (dniLimpio.length < 7 || dniLimpio.length > 8) {
        mostrarModalError(
            'Dato inválido',
            'El DNI debe tener entre 7 y 8 dígitos.'
        );

        dni.focus();
        return false;
    }

    const telefonoLimpio = telefono.value.trim();

    if (telefonoLimpio === '') {
        mostrarModalError(
            'Dato obligatorio',
            'El teléfono es obligatorio.'
        );

        telefono.focus();
        return false;
    }

    if (!/^\d+$/.test(telefonoLimpio)) {
        mostrarModalError(
            'Dato inválido',
            'El teléfono solo puede contener números.'
        );

        telefono.focus();
        return false;
    }

    if (telefonoLimpio.length < 10 || telefonoLimpio.length > 12) {
        mostrarModalError(
            'Dato inválido',
            'El número de teléfono debe contener entre 10 y 12 dígitos.'
        );

        telefono.focus();
        return false;
    }

    if (barrio.value.trim() === '') {
        mostrarModalError(
            'Dato obligatorio',
            'El barrio es obligatorio.'
        );

        barrio.focus();
        return false;
    }

    if (calle.value.trim() === '') {
        mostrarModalError(
            'Dato obligatorio',
            'La calle es obligatoria.'
        );

        calle.focus();
        return false;
    }

    const alturaLimpia = altura.value.trim();

    if (alturaLimpia === '') {
        mostrarModalError(
            'Dato obligatorio',
            'La altura es obligatoria.'
        );

        altura.focus();
        return false;
    }

    if (!/^(\d+|s\s*\/?\s*n)$/i.test(alturaLimpia)) {
        mostrarModalError(
            'Dato inválido',
            'La altura debe ser un número. Si la dirección no tiene, escribí S/N.'
        );

        altura.focus();
        return false;
    }

    return true;
}
}
