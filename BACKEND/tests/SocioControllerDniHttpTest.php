<?php

use PHPUnit\Framework\TestCase;

class SocioControllerDniHttpTest extends TestCase
{
    private const BASE_URL =
        'http://localhost/Proyecto/BACKEND/controllers/';

    public function testDniInvalidoDevuelveError400(): void
    {
        $usuario = getenv('TEST_LOGIN_USER');
        $contrasenia = getenv('TEST_LOGIN_PASSWORD');

        if (!$usuario || !$contrasenia) {
            $this->markTestSkipped(
                'Configura TEST_LOGIN_USER y TEST_LOGIN_PASSWORD.'
            );
        }

        // 1. Iniciar sesión como administrador
        $login = $this->enviarPeticion(
            self::BASE_URL . 'AuthController.php',
            'POST',
            [
                'usuario' => $usuario,
                'contrasenia' => $contrasenia
            ]
        );

        $this->assertSame(200, $login['status'], 'Falló el login. Respuesta: ' . $login['body']);

        // 2. Recuperar la cookie de sesión PHP
        $cookie = null;

        foreach ($login['headers'] as $header) {
            if (preg_match(
                '/^Set-Cookie:\s*(PHPSESSID=[^;]+)/i',
                $header,
                $coincidencias
            )) {
                // Guardamos la última cookie PHPSESSID recibida.
                $cookie = $coincidencias[1];
            }
        }

        $this->assertNotNull(
            $cookie,
            'El login no devolvió la cookie de sesión.'
        );

        // 3. Intentar crear un socio con DNI inválido
        $respuesta = $this->enviarPeticion(
            self::BASE_URL . 'SocioController.php',
            'POST',
            [
                'nombre' => 'Juan',
                'apellido' => 'Perez',
                'dni' => '123ABC78',
                'telefono' => '3564123456',
                'barrio' => 'Centro',
                'calle' => 'San Martin',
                'altura' => '123'
            ],
            $cookie
        );

        // 4. Comprobar el resultado
        $this->assertSame(400, $respuesta['status']);

        $datos = json_decode($respuesta['body'], true);

        $this->assertSame(
            'El DNI debe contener exactamente 8 números.',
            $datos['message'] ?? null
        );
    }

    private function enviarPeticion(
        string $url,
        string $metodo,
        ?array $datos = null,
        ?string $cookie = null
    ): array {
        $cabeceras = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];

        if ($cookie !== null) {
            $cabeceras[] = 'Cookie: ' . $cookie;
        }

        $opciones = [
            'http' => [
                'method' => $metodo,
                'header' => implode("\r\n", $cabeceras),
                'ignore_errors' => true,
                'timeout' => 10
            ]
        ];

        if ($datos !== null) {
            $opciones['http']['content'] = json_encode($datos);
        }

        $contexto = stream_context_create($opciones);

        $body = @file_get_contents(
            $url,
            false,
            $contexto
        );

        $headers = $http_response_header ?? [];
        $status = 0;

        if (
            isset($headers[0]) &&
            preg_match('/HTTP\/\S+\s+(\d{3})/', $headers[0], $matches)
        ) {
            $status = (int) $matches[1];
        }

        $this->assertNotFalse(
            $body,
            'No se pudo conectar con ' . $url
        );

        return [
            'status' => $status,
            'body' => $body,
            'headers' => $headers
        ];
    }
}
