import { mostrarModalError } from "./ModalErrorController.js";
import { pedir } from "../api/pedir.js";

iniciarMenu();

function iniciarMenu() {
    //                  VARIABLES

    // MENU EN PANTALLAS CHICAS
    const btnAbrirMenu = document.getElementById('btnAbrirMenu');
    const fondoMenu = document.getElementById('fondoMenu');

    // MODAL
    const modalCerrarSesion = document.getElementById('modalCerrarSesion');
    const botonesCancelar = document.querySelectorAll('.modal_boton_cancelar');
    const botonesCerrarModal = document.querySelectorAll('.modal_close');

    // BTNS PARA NAVEGAR Y CERRAR SESION
    const botonesSecciones = document.querySelectorAll('.boton[data-pagina]');
    const btnCerrarSesion = document.getElementById('btnCerrarSesion');
    const btnCerrarSesionModal = document.getElementById('btnCerrarSesionModal');

    //                  COMPORTAMIENTOS

    // ABRIR Y CERRAR EL MENU EN PANTALLAS CHICAS
    btnAbrirMenu.addEventListener('click', () => mostrarMenu(true));
    fondoMenu.addEventListener('click', () => mostrarMenu(false));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') mostrarMenu(false);
    });

    // NAVEGAR ENTRE PAGINAS
    botonesSecciones.forEach(boton => {
        boton.addEventListener('click', () => {
            window.location.href = boton.dataset.pagina;
        });
    });

    // CERRAR SESION
    btnCerrarSesion.addEventListener('click', () => {
        mostrarMenu(false);
        modalCerrarSesion.classList.add('modal--show');
    });

    btnCerrarSesionModal.addEventListener('click', async () => {
        closeModal(modalCerrarSesion);
        await cerrarSesion();
    });

    // TODOS LOS BOTONES PARA CANCELAR Y CERRAR MODALES
    [...botonesCancelar, ...botonesCerrarModal].forEach(boton => {
        boton.addEventListener('click', () => {
            closeModal(boton.closest('.modal'));
        });
    });

    lucide.createIcons();

    //                  FUNCIONES

    function mostrarMenu(abierto) {
        document.body.classList.toggle('menu-abierto', abierto);
        btnAbrirMenu.setAttribute('aria-expanded', abierto);
    }

    // CERRAR MODALES
    function closeModal(modal) {
        modal.classList.remove('modal--show');
    }

    async function cerrarSesion() {
        try {
            await pedir('LogoutController.php', 'POST');

            sessionStorage.removeItem('tokenPestania');
            sessionStorage.removeItem('usuarioLogeado');

            window.location.href = 'login.php';
        } catch (error) {
            mostrarModalError('Error al cerrar sesión', error.message);
        }
    }
}
