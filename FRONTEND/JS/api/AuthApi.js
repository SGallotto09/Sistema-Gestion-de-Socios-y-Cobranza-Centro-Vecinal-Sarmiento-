import { pedir } from "./pedir.js";

export class LoginApi {
    async iniciarSesion(usuario, contrasenia) {
        const usuarioEncontrado = await pedir('AuthController.php', 'POST', {
            usuario: usuario,
            contrasenia: contrasenia
        });

        sessionStorage.setItem('tokenPestania', usuarioEncontrado.token);

        return usuarioEncontrado;
    }
}
