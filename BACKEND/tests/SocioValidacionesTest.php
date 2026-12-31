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
            'El DNI debe tener 7 u 8 números.'
        );

        validarCampos($datos);
    }

    public function testValidarCamposAceptaDniDeSieteNumeros(): void
    {
        $resultado = validarCampos($this->datosValidos(['dni' => '5123456']));

        $this->assertSame('5123456', $resultado['dni']);
    }

    /**
     * @dataProvider dnisConLargoInvalido
     */
    public function testValidarCamposRechazaDniConLargoInvalido(string $dni): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('El DNI debe tener 7 u 8 números.');

        validarCampos($this->datosValidos(['dni' => $dni]));
    }

    public static function dnisConLargoInvalido(): array
    {
        return [
            'seis números' => ['512345'],
            'nueve números' => ['512345678'],
        ];
    }

    /**
     * @dataProvider alturasSinNumero
     */
    public function testValidarCamposGuardaCeroSiLaDireccionNoTieneNumero(string $altura): void
    {
        $resultado = validarCampos($this->datosValidos(['altura' => $altura]));

        $this->assertSame('0', $resultado['altura']);
    }

    public static function alturasSinNumero(): array
    {
        return [['S/N'], ['s/n'], ['SN'], [' s / n ']];
    }

    public function testValidarCamposRechazaAlturaConTexto(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('La altura debe ser un número, o S/N si la dirección no tiene.');

        validarCampos($this->datosValidos(['altura' => '12 bis']));
    }

    private function datosValidos(array $cambios = []): array
    {
        return array_merge([
            'nombre' => 'Juan',
            'apellido' => 'Perez',
            'dni' => '12345678',
            'telefono' => '3564123456',
            'barrio' => 'Centro',
            'calle' => 'San Martin',
            'altura' => '123',
        ], $cambios);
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