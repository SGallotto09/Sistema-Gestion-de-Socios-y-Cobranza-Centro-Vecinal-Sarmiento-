<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../utils/socioValidaciones.php';

class SocioValidacionesTest extends TestCase
{
    public function testValidarCamposAceptaDatosValidos(): void
    {
        $datos = [
            'nombre' => 'Juan',
            'apellido' => 'Perez',
            'dni' => '12345678',
            'telefono' => '3564123456',
            'barrio' => 'Centro',
            'calle' => 'San Martin',
            'altura' => '123',
        ];

        $resultado = validarCampos($datos);

        $this->assertSame($datos, $resultado);
    }

    public function testValidarCamposRechazaApellidoVacio(): void
    {
        $datos = [
            'nombre' => 'Juan',
            'apellido' => '',
            'dni' => '12345678',
            'telefono' => '3564123456',
            'barrio' => 'Centro',
            'calle' => 'San Martin',
            'altura' => '123',
        ];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('El apellido es obligatorio.');

        validarCampos($datos);
    }

    public function testValidarCamposRechazaDniInvalido(): void
    {
        $datos = [
            'nombre' => 'Juan',
            'apellido' => 'Perez',
            'dni' => '123ABC78',
            'telefono' => '3564123456',
            'barrio' => 'Centro',
            'calle' => 'San Martin',
            'altura' => '123',
        ];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(
            'El DNI debe contener exactamente 8 números.'
        );

        validarCampos($datos);
    }

    public function testValidarCamposNormalizaEspacios(): void
    {
        $datos = [
            'nombre' => '  Juan  ',
            'apellido' => '  Perez   Lopez ',
            'dni' => '12345678',
            'telefono' => '3564 123456',
            'barrio' => ' Centro ',
            'calle' => 'San   Martin',
            'altura' => '123',
        ];

        $resultado = validarCampos($datos);

        $this->assertSame('Juan', $resultado['nombre']);
        $this->assertSame('Perez Lopez', $resultado['apellido']);
        $this->assertSame('3564123456', $resultado['telefono']);
        $this->assertSame('San Martin', $resultado['calle']);
    }

    public function testValidarIdRechazaIdInvalido(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('ID inválido.');

        validarId(['id' => 'abc']);
    }
}