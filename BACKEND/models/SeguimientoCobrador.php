<?php

class SeguimientoCobradorModel {
    function iniciar($conexion, $idCobrador, $latitud, $longitud, $precision) {
        $conexion->beginTransaction();

        try {
            $borrarRecorrido = $conexion->prepare("DELETE FROM seguimiento_cobrador_punto WHERE id_cobrador = :id_cobrador");
            $borrarRecorrido->execute(['id_cobrador' => $idCobrador]);

            $query = "INSERT INTO seguimiento_cobrador (id_cobrador, latitud, longitud, precision_metros, activo, actualizado_en)
                      VALUES (:id_cobrador, :latitud, :longitud, :precision_metros, 1, NOW())
                      ON DUPLICATE KEY UPDATE latitud = VALUES(latitud), longitud = VALUES(longitud),
                      precision_metros = VALUES(precision_metros), activo = 1, actualizado_en = NOW()";
            $stmt = $conexion->prepare($query);
            $stmt->execute([
                'id_cobrador' => $idCobrador,
                'latitud' => $latitud,
                'longitud' => $longitud,
                'precision_metros' => $precision,
            ]);

            $this->guardarPunto($conexion, $idCobrador, $latitud, $longitud, $precision);
            $conexion->commit();
            return true;
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) $conexion->rollBack();
            throw $e;
        }
    }

    function actualizar($conexion, $idCobrador, $latitud, $longitud, $precision) {
        $conexion->beginTransaction();

        try {
            $verificar = $conexion->prepare("SELECT activo FROM seguimiento_cobrador WHERE id_cobrador = :id_cobrador FOR UPDATE");
            $verificar->execute(['id_cobrador' => $idCobrador]);

            if ((int)$verificar->fetchColumn() !== 1) {
                throw new Exception('El seguimiento no está iniciado.');
            }

            $stmt = $conexion->prepare("UPDATE seguimiento_cobrador SET latitud = :latitud, longitud = :longitud,
                                        precision_metros = :precision_metros, actualizado_en = NOW()
                                        WHERE id_cobrador = :id_cobrador AND activo = 1");
            $stmt->execute([
                'id_cobrador' => $idCobrador,
                'latitud' => $latitud,
                'longitud' => $longitud,
                'precision_metros' => $precision,
            ]);

            $this->guardarPunto($conexion, $idCobrador, $latitud, $longitud, $precision);
            $conexion->commit();
            return true;
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) $conexion->rollBack();
            throw $e;
        }
    }

    function detener($conexion, $idCobrador) {
        $conexion->beginTransaction();

        try {
            $stmt = $conexion->prepare("UPDATE seguimiento_cobrador SET activo = 0, latitud = NULL, longitud = NULL,
                                        precision_metros = NULL, actualizado_en = NOW()
                                        WHERE id_cobrador = :id_cobrador");
            $stmt->execute(['id_cobrador' => $idCobrador]);

            $borrarRecorrido = $conexion->prepare("DELETE FROM seguimiento_cobrador_punto WHERE id_cobrador = :id_cobrador");
            $borrarRecorrido->execute(['id_cobrador' => $idCobrador]);
            $conexion->commit();
            return true;
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) $conexion->rollBack();
            throw $e;
        }
    }

    function getActivos($conexion) {
        $conexion->beginTransaction();
        try {
            $borrarPuntosVencidos = $conexion->prepare("DELETE p FROM seguimiento_cobrador_punto AS p
                INNER JOIN seguimiento_cobrador AS s ON s.id_cobrador = p.id_cobrador
                WHERE s.activo = 1 AND s.actualizado_en < DATE_SUB(NOW(), INTERVAL 2 MINUTE)");
            $borrarPuntosVencidos->execute();

            $detenerVencidos = $conexion->prepare("UPDATE seguimiento_cobrador SET activo = 0, latitud = NULL,
                longitud = NULL, precision_metros = NULL WHERE activo = 1 AND actualizado_en < DATE_SUB(NOW(), INTERVAL 2 MINUTE)");
            $detenerVencidos->execute();
            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) $conexion->rollBack();
            throw $e;
        }

        $query = "SELECT s.id_cobrador, u.nombre, u.apellido, s.latitud, s.longitud,
                         s.precision_metros, s.actualizado_en
                  FROM seguimiento_cobrador AS s
                  INNER JOIN usuario AS u ON u.id = s.id_cobrador
                  WHERE s.activo = 1 AND s.latitud IS NOT NULL AND s.longitud IS NOT NULL
                  ORDER BY u.apellido ASC, u.nombre ASC";
        $stmt = $conexion->prepare($query);
        $stmt->execute();
        $seguimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($seguimientos as &$seguimiento) {
            $seguimiento['latitud'] = (float)$seguimiento['latitud'];
            $seguimiento['longitud'] = (float)$seguimiento['longitud'];
            $seguimiento['precision_metros'] = (float)$seguimiento['precision_metros'];

            $puntos = $conexion->prepare("SELECT latitud, longitud, creado_en FROM seguimiento_cobrador_punto
                                          WHERE id_cobrador = :id_cobrador ORDER BY id ASC");
            $puntos->execute(['id_cobrador' => $seguimiento['id_cobrador']]);
            $seguimiento['puntos'] = $puntos->fetchAll(PDO::FETCH_ASSOC);

            foreach ($seguimiento['puntos'] as &$punto) {
                $punto['latitud'] = (float)$punto['latitud'];
                $punto['longitud'] = (float)$punto['longitud'];
            }
            unset($punto);
        }
        unset($seguimiento);

        return $seguimientos;
    }

    private function guardarPunto($conexion, $idCobrador, $latitud, $longitud, $precision) {
        $stmt = $conexion->prepare("INSERT INTO seguimiento_cobrador_punto
                                    (id_cobrador, latitud, longitud, precision_metros, creado_en)
                                    VALUES (:id_cobrador, :latitud, :longitud, :precision_metros, NOW())");
        $stmt->execute([
            'id_cobrador' => $idCobrador,
            'latitud' => $latitud,
            'longitud' => $longitud,
            'precision_metros' => $precision,
        ]);
    }
}

?>
