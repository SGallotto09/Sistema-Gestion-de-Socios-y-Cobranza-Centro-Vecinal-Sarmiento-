<?php

class PagoModel {
    function getPagoPorCuota($conexion, $idCuota) {
        $query = "SELECT * FROM pago WHERE id_cuota = :id_cuota";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id_cuota' => $idCuota
        ]);

        $cuota = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cuota === false) {
            return null;
        }

        return $cuota;
    }

    function getCantidadDePagos($conexion) {
        $query = "SELECT COUNT(*) FROM pago AS p 
                JOIN cuota AS c ON p.id_cuota = c.id AND c.estado = 1
                JOIN socio AS s ON c.id_socio = s.id WHERE c.fecha_vencimiento >= CURDATE() AND s.activo = 1";

        $stmt = $conexion->prepare($query);

        $stmt->execute();

        $cantidadPagos = $stmt->fetchColumn();

        return $cantidadPagos;
    }

    // DEJA LA CUOTA COMO PAGADA O NO PAGADA. DEVUELVE false SI YA ESTABA ASÍ, POR EJEMPLO PORQUE LA COBRÓ OTRA PERSONA
    function guardarEstadoPago($conexion, $idCuota, $pagado, $idUsuario) {
        $estado = $pagado ? 1 : 0;
        $conexion->beginTransaction();

        try {
            // FOR UPDATE HACE QUE DOS PERSONAS NO PUEDAN COBRAR LA MISMA CUOTA A LA VEZ
            $stmt = $conexion->prepare("SELECT id FROM cuota WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $idCuota]);

            $pago = $this->getPagoPorCuota($conexion, $idCuota);
            $estadoActual = $pago === null ? 0 : (int)$pago['estado'];

            if ($estadoActual === $estado) {
                $conexion->rollBack();
                return false;
            }

            $queryPago = $pago === null
                ? "INSERT INTO pago (created_by, created_at, estado, id_cuota)
                    VALUES (:id_usuario, :fecha, :estado, :id_cuota)"
                : "UPDATE pago SET estado = :estado, updated_by = :id_usuario, updated_at = :fecha
                    WHERE id_cuota = :id_cuota";

            $stmt = $conexion->prepare($queryPago);

            $stmt->execute([
                'id_usuario' => $idUsuario,
                'fecha'      => date('Y-m-d'),
                'estado'     => $estado,
                'id_cuota'   => $idCuota
            ]);

            $stmt = $conexion->prepare("UPDATE cuota SET estado = :estado WHERE id = :id");

            $stmt->execute([
                'estado' => $estado,
                'id'     => $idCuota
            ]);

            $conexion->commit();
            return true;
        } catch (PDOException $e) {
            $conexion->rollBack();
            throw $e;
        }
    }
}

?>