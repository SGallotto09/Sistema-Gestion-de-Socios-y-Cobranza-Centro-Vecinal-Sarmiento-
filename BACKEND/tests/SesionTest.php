<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../utils/sesion.php';

class SesionTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testAdministradorConSesionTienePermiso(): void
    {
        $_SESSION = ['id' => 1, 'rol' => 'Administrador'];

        $this->assertTrue(esAdministrador());
        $this->assertSame(1, exigirAdministrador());
    }

    public function testUnUsuarioCobradorNoEsAdministrador(): void
    {
        $_SESSION = ['id' => 2, 'rol' => 'Cobrador'];

        $this->assertFalse(esAdministrador());
    }

    public function testSinSesionNoHayPermisos(): void
    {
        $this->assertFalse(esAdministrador());
        $this->assertFalse(esCobrador());
    }

    public function testUnCobradorSinLinkNoTieneAcceso(): void
    {
        $_SESSION = ['id_cobrador' => 2];

        $this->assertFalse(esCobrador());
    }
}
