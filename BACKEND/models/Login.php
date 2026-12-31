<?php

class LoginModel {
    function validarUsuario($conexion, $usuario, $contrasenia) {
        $query = "SELECT id, usuario, nombre, apellido, rol, contrasenia FROM usuario WHERE usuario = :usuario AND activo = 1";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'usuario' => $usuario,
        ]);

        $usuarioEncontrado = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuarioEncontrado) return false;

        if (!password_verify($contrasenia, $usuarioEncontrado['contrasenia'])) return false;

        return [
            'id' => $usuarioEncontrado['id'],
            'usuario' => $usuarioEncontrado['usuario'],
            'nombre' => $usuarioEncontrado['nombre'],
            'apellido' => $usuarioEncontrado['apellido'],
            'rol' => $usuarioEncontrado['rol'],
        ];
    }
}

?>
