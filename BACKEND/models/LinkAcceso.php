<?php

date_default_timezone_set('America/Argentina/Buenos_Aires');

class LinkAcceso {
    function createLinkAcceso($conexion, $idAdministrador, $idCobrador, $duracionToken) {
        $token = bin2hex(random_bytes(32));
        $fechaVencimiento = date('Y-m-d H:i:s', strtotime("+{$duracionToken} hours"));

        $query = "INSERT INTO link_acceso (token, activo, created_by, destinado_a, fecha_creacion, fecha_vencimiento)
                    VALUES (:token, :activo, :created_by, :destinado_a, :fecha_creacion, :fecha_vencimiento)";
        
        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'token' => $token,
            'activo' => 1,
            'created_by' => $idAdministrador,
            'destinado_a' => $idCobrador,
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'fecha_vencimiento' => $fechaVencimiento
        ]);

        $idCreado = $conexion->lastInsertId();

        if ($idCreado === '0') {
            return false;
        }

        return [
            'token' => $token,
            'destinado_a' => $idCobrador,
            'fecha_vencimiento' => $fechaVencimiento,
            'duracionToken' => $duracionToken
        ];
    }

    function validarLinkAcceso($conexion, $token) {
        $query = "SELECT id, destinado_a FROM link_acceso WHERE token = :token AND activo = 1 AND fecha_vencimiento > :ahora";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'token' => $token,
            'ahora' => date('Y-m-d H:i:s')
        ]);

        $link = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$link) {
            return false;
        }

        return $link;
    }

    // SE CONSULTA EN CADA PEDIDO DEL COBRADOR: CUANDO EL LINK VENCE O SE DESACTIVA, SU ACCESO SE CORTA EN EL MOMENTO
    function estaVigente($conexion, $idLink) {
        $query = "SELECT COUNT(*) FROM link_acceso AS l
                    JOIN usuario AS u ON u.id = l.destinado_a AND u.activo = 1
                    WHERE l.id = :id AND l.activo = 1 AND l.fecha_vencimiento > :ahora";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id' => $idLink,
            'ahora' => date('Y-m-d H:i:s')
        ]);

        return $stmt->fetchColumn() > 0;
    }
}

?>