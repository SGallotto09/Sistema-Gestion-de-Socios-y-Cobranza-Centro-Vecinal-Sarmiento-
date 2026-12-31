import { LoginApi } from "../api/AuthApi.js";
import { mostrarModalError } from "./ModalErrorController.js";
import { guardarConBoton } from "../utils/botones.js";

iniciarLogin();

function iniciarLogin() {
    const loginApi = new LoginApi();

    const formLogin = document.getElementById('formLogin');
    const txtUsuario = document.getElementById('txtUsuario');
    const txtContrasenia = document.getElementById('txtContrasenia');
    const btnIniciarSesion = document.getElementById('btnIniciarSesion');

    lucide.createIcons();

    txtUsuario.addEventListener('input', () => {
        txtUsuario.value = txtUsuario.value.replace(/\s/g, '');
    });

    // EL ENVÍO DEL FORMULARIO SIRVE TANTO PARA EL BOTÓN COMO PARA LA TECLA ENTER
    formLogin.addEventListener('submit', (e) => {
        e.preventDefault();

        if (validarCampos()) guardarConBoton(btnIniciarSesion, iniciarSesion);
    });

    function validarCampos() {
        if (txtUsuario.value === '') {
            mostrarModalError('Dato obligatorio', 'El usuario es obligatorio.');
            txtUsuario.focus();
            return false;
        }

        if (!/^[A-Za-z0-9._-]{1,50}$/.test(txtUsuario.value)) {
            mostrarModalError('Usuario inválido', 'Usá solo letras sin tilde, números, punto, guion o guion bajo.');
            txtUsuario.focus();
            return false;
        }

        if (txtContrasenia.value === '') {
            mostrarModalError('Dato obligatorio', 'La contraseña es obligatoria.');
            txtContrasenia.focus();
            return false;
        }

        return true;
    }

    async function iniciarSesion() {
        try {
            const usuarioEncontrado = await loginApi.iniciarSesion(txtUsuario.value, txtContrasenia.value);

            sessionStorage.setItem('usuarioLogeado', JSON.stringify(usuarioEncontrado));

            window.location.href = 'dashboard.php';
        } catch (error) {
            mostrarModalError('Error al iniciar sesión', error.message);

            txtUsuario.value = '';
            txtContrasenia.value = '';
            txtUsuario.focus();
        }
    }
}
