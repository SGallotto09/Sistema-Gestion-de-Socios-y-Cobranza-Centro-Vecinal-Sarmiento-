<?php
require_once '../models/Cuota.php';

class SocioModel {
    function getSocios($conexion) {
        $querySocios = "  SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura, p.titulo
                FROM socio AS s 
                JOIN periodo AS p ON s.id_periodo = p.id AND s.eliminado IS NULL
                ORDER BY s.apellido ASC, s.nombre ASC  ";

        $stmt = $conexion->prepare($querySocios);

        $stmt->execute();

        $socios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$socios) {
            return null;
        }

        return $socios;
    }

    function getSociosDadosDeBaja($conexion) {
        $query = "SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura, p.titulo, s.deleted_at
                  FROM socio AS s
                  JOIN periodo AS p ON s.id_periodo = p.id
                  WHERE s.eliminado = 1
                  ORDER BY s.apellido ASC, s.nombre ASC";

        $stmt = $conexion->prepare($query);
        $stmt->execute();
        $socios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $socios ?: null;
    }

    function getCantidadSocios($conexion) {
        $query = "SELECT COUNT(*) AS cantidad FROM socio AS s 
                JOIN cuota AS c ON c.id_socio = s.id 
                AND s.eliminado IS NULL";
        
        $stmt = $conexion->prepare($query);

        $stmt->execute();

        $cantidad = $stmt->fetch(PDO::FETCH_ASSOC);

        return $cantidad;
    }

    function getSociosCobranza($conexion) {
        $querySocios = "SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura,
                        c.id AS idCuota,
                        COALESCE((SELECT pg.estado FROM pago AS pg WHERE pg.id_cuota = c.id ORDER BY pg.id DESC LIMIT 1), 0) AS estadoCuota
                    FROM socio AS s
                    INNER JOIN (
                        SELECT id_socio, MAX(id) AS id_cuota
                        FROM cuota
                        WHERE fecha_creacion <= CURDATE()
                        AND fecha_vencimiento >= CURDATE()
                        GROUP BY id_socio
                    ) AS ultimaCuota ON ultimaCuota.id_socio = s.id
                    INNER JOIN cuota AS c ON c.id = ultimaCuota.id_cuota
                    WHERE s.eliminado IS NULL
                    ORDER BY s.apellido ASC, s.nombre ASC;";

        $stmt = $conexion->prepare($querySocios);

        $stmt->execute();

        $socios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$socios) {
            return null;
        }

        return $socios;
    }

    function getSocioById($conexion, $idSocio) {
        $query = "SELECT * FROM socio WHERE id = :id";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id' => $idSocio
        ]);

        $socio = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$socio) {
            return null;
        }

        return $socio;
    }

    function getSociosFiltro($conexion, $parametro) {
        $columnasPermitidas = [
            'id',
            'dni',
            'barrio',
            'calle'
        ];

        // ESTA FUNCION COMPRUEBA SI EL VALOR DE $parametro ESTA DENTRO DEL ARRAY $columnasPermitidas
        // LO NIEGO POR SI VALIDA Q EL VALOR ESTA DENTRO DEL ARRAY, NO ENTRE AL IF
        if (!in_array($parametro, $columnasPermitidas, true)) {
            $parametro = 'apellido ASC, nombre';
        }

        $query = "  SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura, s.estado, p.titulo 
                    FROM socio AS s JOIN periodo AS p ON s.id_periodo = p.id 
                    ORDER BY $parametro ASC  ";

        $stmt = $conexion->prepare($query);

        $stmt->execute();

        $socios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$socios) {
            return null;
        }

        return $socios;
    }

    function createSocio($conexion, $datos, $idAdministrador) {
        $query = "INSERT INTO socio (nombre, apellido, dni, telefono, barrio, calle, altura, activo, id_periodo, created_by, created_at) 
                VALUES (:nombre, :apellido, :dni, :telefono, :barrio, :calle, :altura, :activo, :id_periodo, :created_by, :created_at)";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'nombre'        => $datos['nombre'],
            'apellido'      => $datos['apellido'],
            'dni'           => $datos['dni'],
            'telefono'      => $datos['telefono'],
            'barrio'        => $datos['barrio'],
            'calle'         => $datos['calle'],
            'altura'        => $datos['altura'],
            'activo'        => 1,
            'id_periodo'    => 1,
            'created_by'    => $idAdministrador,
            'created_at'    => date('Y-m-d'),
        ]);

        $idSocioCreado = $conexion->lastInsertId();

        if (!$idSocioCreado) {
            return null;
        }

        return [
            'idSocioCreado' => $idSocioCreado,
            'id_periodo'    => 1
        ];
    }

    function updateSocio($conexion, $idUpdate, $datos, $idAdministrador) {
        $query = "UPDATE socio SET nombre = :nombre,
                        apellido = :apellido,
                        dni = :dni,
                        telefono = :telefono,
                        barrio = :barrio,
                        calle = :calle,
                        altura = :altura,
                        updated_by = :updated_by,
                        updated_at = :updated_at
                        WHERE id = :id";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id'           => $idUpdate,
            'nombre'       => $datos['nombre'],
            'apellido'     => $datos['apellido'],
            'dni'          => $datos['dni'],
            'telefono'     => $datos['telefono'],
            'barrio'       => $datos['barrio'],
            'calle'        => $datos['calle'],
            'altura'       => $datos['altura'],
            'updated_by'   => $idAdministrador,
            'updated_at'   => date('Y-m-d'),
        ]);

        $filasModificadas = $stmt->rowCount();

        if ($filasModificadas === 0) {
            return false;
        }

        return true;
    }

    function deleteSocio($conexion, $idEliminar, $idAdministrador) {
        $query = "UPDATE socio SET activo = :activo,
                    eliminado = :eliminado, 
                    deleted_by = :deleted_by, 
                    deleted_at = :deleted_at 
                    WHERE id = :id";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id'         => $idEliminar,
            'activo'     => 0,
            'eliminado'  => 1,
            'deleted_by' => $idAdministrador,
            'deleted_at' => date('Y-m-d')
        ]);

        $filasModificadas = $stmt->rowCount();

        if ($filasModificadas === 0) {
            return false;
        }

        return true;
    }

    function reactivarSocio($conexion, $idSocio, $idAdministrador) {
        $query = "UPDATE socio SET activo = 1, eliminado = NULL, deleted_by = NULL, deleted_at = NULL, updated_by = :updated_by, updated_at = :updated_at WHERE id = :id AND eliminado = 1";

        $stmt = $conexion->prepare($query);
        
        $stmt->execute([
            'id' => $idSocio,
            'updated_by' => $idAdministrador,
            'updated_at' => date('Y-m-d'),
        ]);

        return $stmt->rowCount() > 0;
    }

    function darDeBajaSocio($conexion, $idSocio) {
        $sql = "UPDATE socio SET activo = 0 WHERE id = :id_socio";

        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            ':id_socio' => $idSocio
        ]);
    }
}

?>
