<?php

$titulo = 'Login usuario';
$estilos = ['login.css'];
$controladores = ['LoginController.js'];
$conTema = false;

require 'componentes/cabecera.php';

?>
<body>
    <div class="contenedor-general-login">
        <div class="contenedor-mensaje">
            <div class="titulo-mensaje">
                <img src="<?= recurso('Image/logo.webp') ?>" alt="Logo Centro vecinal Sarmiento" width="500" height="500">
                <h2>Centro Vecinal Sarmiento</h2>
            </div>

            <div class="texto-mensaje">
                <h3>¡Bienvenido!</h3>
                <p>Por favor, inicie sesión para continuar.</p>
            </div>
        </div>

        <div class="contenedor-form">
            <form class="form" id="formLogin" novalidate>
                <div class="titulo-form">
                    <h2>Iniciar sesión:</h2>
                </div>

                <div class="inputs-form">
                    <div class="input">
                        <h4>Usuario:</h4>
                        <input type="text" placeholder="Ingrese su usuario" id="txtUsuario" autocomplete="username" maxlength="50" pattern="[A-Za-z0-9._\-]+" spellcheck="false" autocapitalize="off">
                    </div>

                    <div class="input">
                        <h4>Contraseña:</h4>
                        <input type="password" autocomplete="current-password" placeholder="Ingrese su contraseña" id="txtContrasenia">
                    </div>
                </div>

                <div class="contenedor-boton-sesion">
                    <button type="submit" id="btnIniciarSesion">Ingresar</button>
                </div>
            </form>
        </div>

        <div class="footer">
            <h4>© Copyright 2026 Sistema de Socios y Cobranzas - Centro vecinal Sarmiento</h4>
        </div>
    </div>

    <?php require 'componentes/modalError.php'; ?>
</body>
</html>
