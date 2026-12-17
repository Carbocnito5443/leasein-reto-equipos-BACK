<?php

declare(strict_types=1);

use App\Application\Equipos\ValidarCodigos;
use App\Domain\Equipos\RepositorioEquipos;
use PHPUnit\Framework\TestCase;

final class ValidarCodigosTest extends TestCase
{
    public function testClasificaPorSubcadenaLiteralSinDistinguirMayusculas(): void
    {
        $repositorio = $this->createMock(RepositorioEquipos::class);
        $repositorio->expects($this->once())
            ->method('listarCodigos')
            ->willReturn(['EQ001', 'EQ-A12', 'LAB_100%']);

        $resultado = (new ValidarCodigos($repositorio))->ejecutar([
            ' eq ', 'EQ', 'A12', '_100%', 'EQ999', 'no_', '%1', '  ',
        ]);

        self::assertSame([
            'encontrados' => ['eq', 'A12', '_100%'],
            'no_encontrados' => ['EQ999', 'no_', '%1'],
        ], $resultado);
    }

    public function testDevuelveListasVaciasOCodigosSinCoincidencia(): void
    {
        $repositorio = $this->createStub(RepositorioEquipos::class);
        $repositorio->method('listarCodigos')->willReturn([]);
        $validar = new ValidarCodigos($repositorio);

        self::assertSame(['encontrados' => [], 'no_encontrados' => ['0']], $validar->ejecutar(['0']));
        self::assertSame(['encontrados' => [], 'no_encontrados' => []], $validar->ejecutar([]));
    }
}
