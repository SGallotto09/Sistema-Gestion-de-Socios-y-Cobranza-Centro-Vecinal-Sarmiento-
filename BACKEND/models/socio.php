<?php
require_once __DIR__ . '/Cuota.php';

class SocioModel {
    function getSocios($conexion) {
        $querySocios = "  SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura, p.titulo
                FROM socio AS s 
                JOIN periodo AS p ON s.id_periodo = p.id
                WHERE s.activo = 1
                ORDER BY s.apellido ASC, s.nombre ASC  ";

        $stmt = $conexion->prepare($querySocios);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // UN SOLO SOCIO CON LOS DATOS DEL LISTADO: DESPUÉS DE GUARDARLO, LA PANTALLA ACTUALIZA ESA FILA SIN VOLVER A PEDIR TODAS
    function getSocioDelListado($conexion, $idSocio) {
        $query = "SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura, p.titulo
                FROM socio AS s
                JOIN periodo AS p ON s.id_periodo = p.id
                WHERE s.id = :id";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'id' => $idSocio
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // INCLUYE A LOS QUE DIO DE BAJA UN ADMINISTRADOR Y A LOS QUE SE DAN DE BAJA SOLOS POR DEBER DOS CUOTAS
    function getSociosDadosDeBaja($conexion) {
        $query = "SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura, p.titulo, s.deleted_at
                  FROM socio AS s
                  JOIN periodo AS p ON s.id_periodo = p.id
                  WHERE s.activo = 0
                  ORDER BY s.apellido ASC, s.nombre ASC";

        $stmt = $conexion->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getCantidadSocios($conexion) {
        $query = "SELECT COUNT(*) AS cantidad FROM socio WHERE activo = 1";

        $stmt = $conexion->prepare($query);

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }

    function getSociosCobranza($conexion) {
        $querySocios = "SELECT s.id, s.nombre, s.apellido, s.dni, s.telefono, s.barrio, s.calle, s.altura,
                        c.id AS idCuota,
                        COALESCE((SELECT pg.estado FROM pago AS pg WHERE pg.id_cuota = c.id ORDER BY pg.id DESC LIMIT 1), 0) AS estadoCuota,
                        (SELECT COUNT(*) FROM visita AS v WHERE v.id_cuota = c.id) AS cantidadVisitas
                    FROM socio AS s
                    INNER JOIN (
                        SELECT id_socio, MAX(id) AS id_cuota
                        FROM cuota
                        WHERE fecha_creacion <= CURDATE()
                        AND fecha_vencimiento >= CURDATE()
                        GROUP BY id_socio
                    ) AS ultimaCuota ON ultimaCuota.id_socio = s.id
                    INNER JOIN cuota AS c ON c.id = ultimaCuota.id_cuota
                    WHERE s.activo = 1
                    ORDER BY s.apellido ASC, s.nombre ASC;";

        $stmt = $conexion->prepare($querySocios);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    // BUSCA OTRO SOCIO CON EL MISMO DNI. SE COMPARA COMO NÚMERO PARA QUE 05123456 Y 5123456 CUENTEN COMO EL MISMO
    function getSocioByDni($conexion, $dni, $idExcluido = 0) {
        $query = "SELECT id, nombre, apellido, activo
                  FROM socio
                  WHERE CAST(dni AS UNSIGNED) = CAST(:dni AS UNSIGNED) AND id <> :id
                  ORDER BY activo DESC, id ASC
                  LIMIT 1";

        $stmt = $conexion->prepare($query);

        $stmt->execute([
            'dni' => $dni,
            'id'  => $idExcluido
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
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
        $query = "UPDATE socio SET activo = 1, eliminado = NULL, deleted_by = NULL, deleted_at = NULL, updated_by = :updated_by, updated_at = :updated_at WHERE id = :id AND activo = 0";

        $stmt = $conexion->prepare($query);
        
        $stmt->execute([
            'id' => $idSocio,
            'updated_by' => $idAdministrador,
            'updated_at' => date('Y-m-d'),
        ]);

        return $stmt->rowCount() > 0;
    }

    function darDeBajaSocio($conexion, $idSocio) {
        $sql = "UPDATE socio SET activo = 0, eliminado = 1, deleted_at = :deleted_at WHERE id = :id_socio";

        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            'id_socio'   => $idSocio,
            'deleted_at' => date('Y-m-d')
        ]);
    }
}

?>
