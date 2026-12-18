<?php

date_default_timezone_set('America/Argentina/Buenos_Aires');

class CuotaModel {
    function getCuotaById($conexion, $idCuota) {
        $query = "SELECT * FROM cuota WHERE id = :id";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id' => $idCuota
        ]);

        $cuota = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cuota) {
            return false;
        }

        return $cuota;
    }

    function getHistorialCuotasSocio($conexion, $idSocio) {
        $query = "SELECT c.id, p.titulo AS periodo, c.fecha_vencimiento,
                         COALESCE(pg.estado, 0) AS estado,
                         CASE WHEN pg.estado = 1 THEN COALESCE(pg.updated_at, pg.created_at) ELSE NULL END AS fecha_pago
                  FROM cuota AS c
                  LEFT JOIN periodo AS p ON p.id = c.id_periodo
                  LEFT JOIN pago AS pg ON pg.id_cuota = c.id
                  WHERE c.id_socio = :id_socio
                  ORDER BY c.fecha_vencimiento DESC, c.id DESC";

        $stmt = $conexion->prepare($query);
        $stmt->execute(['id_socio' => $idSocio]);
        $cuotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $cuotas ?: null;
    }

    function getUltimasCuotasSocios($conexion) {
        $queryCuotas = "SELECT c.*, s.id_periodo as idPS FROM cuota as c 
                        INNER JOIN(SELECT id_socio, MAX(id) AS ultima_cuota FROM cuota GROUP BY id_socio)
                        ultimas ON c.id = ultimas.ultima_cuota
                        INNER JOIN socio as s
                        ON c.id_socio = s.id WHERE s.activo = 1";

        $stmt = $conexion->prepare($queryCuotas);

        $stmt->execute();

        $cuotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$cuotas) {
            return null;
        }

        return $cuotas;
    }

    function getCuotasSinPagar($conexion) {
        $query = "SELECT COUNT(*) FROM cuota AS c JOIN socio AS s ON c.id_socio = s.id 
        WHERE c.estado = 0 AND s.activo = 1 AND c.fecha_vencimiento >= :fecha_actual";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'fecha_actual' => date('Y-m-d')
        ]);

        $cuotasSinPagar = $stmt->fetchColumn();

        return $cuotasSinPagar;
    }

    function getSociosConDosCuotasImpagas($conexion) {
        $query = "WITH cuotas_vencidas AS (SELECT c.id, c.id_socio, c.estado, c.fecha_vencimiento,
                    ROW_NUMBER() OVER (PARTITION BY c.id_socio ORDER BY c.fecha_vencimiento DESC) AS numero_cuota
                FROM cuota c
                WHERE c.fecha_vencimiento < CURDATE())

                SELECT cv.id_socio FROM cuotas_vencidas cv INNER JOIN socio s ON s.id = cv.id_socio WHERE s.activo = 1
                AND cv.numero_cuota <= 2 GROUP BY cv.id_socio HAVING COUNT(*) = 2 AND SUM(cv.estado = 'No Pagado') = 2";

        $stmt = $conexion->prepare($query);

        $stmt->execute();

        $sociosConCuotasImpagas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$sociosConCuotasImpagas) {
            return null;
        }

        return $sociosConCuotasImpagas;
    }

    function createCuotaSocio($conexion, $idSocio, $idPeriodoSocio) {
        $query = "INSERT INTO cuota (fecha_creacion, fecha_vencimiento, estado, id_socio, id_periodo)
                    VALUES (:fecha_creacion, :fecha_vencimiento, :estado, :id_socio, :id_periodo)";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'fecha_creacion'    => date('Y-m-d'),
            'fecha_vencimiento' => (new DateTime())->modify('+2 months')->format('Y-m-d'),
            'estado'            => 0,
            'id_socio'          => $idSocio,
            'id_periodo'        => $idPeriodoSocio,
        ]);

        return true;
    }
}

?>
