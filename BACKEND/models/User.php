<?php

class UserModel {
    // LA CONTRASEÑA NO SE PIDE NUNCA: ESTOS DATOS VIAJAN AL NAVEGADOR
    private const DATOS = 'id, usuario, nombre, apellido, dni, rol';

    function getCobradores($conexion) {
        $query = "SELECT " . self::DATOS . " FROM usuario WHERE rol = :rol";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'rol' => 'Cobrador'
        ]);

        $cobradores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$cobradores) {
            return null;
        }

        return $cobradores;
    }

    function getCobradorById($conexion, $idCobrador) {
        $query = "SELECT " . self::DATOS . " FROM usuario WHERE id = :id AND rol = :rol";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id'  => $idCobrador,
            'rol' => 'Cobrador'
        ]);

        $cobrador = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cobrador) {
            return null;
        }

        return $cobrador;
    }

    function getAdministradores($conexion) {
        $query = "SELECT " . self::DATOS . " FROM usuario WHERE rol = :rol";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'rol' => 'Administrador'
        ]);

        $administradores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$administradores) {
            return null;
        }

        return $administradores;
    }

    function getAdministradorById($conexion, $idAdministrador) {
        $query = "SELECT " . self::DATOS . " FROM usuario WHERE id = :id AND rol = :rol";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id' => $idAdministrador,
            'rol' => 'Administrador'
        ]);

        $administrador = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$administrador) {
            return null;
        }

        return $administrador;
    }
}

?>