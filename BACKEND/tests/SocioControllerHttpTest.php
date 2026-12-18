<?php

use PHPUnit\Framework\TestCase;

class SocioControllerHttpTest extends TestCase
{
    public function testUsuarioNoAutenticadoRecibe401(): void
    {
        $url = 'http://localhost/Proyecto/BACKEND/controllers/SocioController.php';

        $contexto = stream_context_create([
            'http' => [
                'method' => 'GET',
                'ignore_errors' => true,
                'timeout' => 5
            ]
        ]);

        $respuesta = file_get_contents($url, false, $contexto);

        $this->assertNotFalse(
            $respuesta,
            'No se pudo conectar con el controller.'
        );

        $cabeceras = $http_response_header ?? [];

        $this->assertNotEmpty($cabeceras);

        preg_match('/\s(\d{3})\s/', $cabeceras[0], $coincidencias);

        $this->assertSame(
            401,
            (int) ($coincidencias[1] ?? 0),
            'El controller debería devolver HTTP 401.'
        );

        $datos = json_decode($respuesta, true);

        $this->assertSame(
            'Usuario no autenticado.',
            $datos['message'] ?? null
        );
    }
}