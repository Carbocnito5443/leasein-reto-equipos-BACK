<?php

declare(strict_types=1);

use App\Domain\Equipos\RepositorioEquipos;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;

final class EquiposApiTest extends TestCase
{
    public function testElEndpointValidaLaPeticionAntesDeConsultarElInventario(): void
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $repositorio = $this->createMock(RepositorioEquipos::class);
        $repositorio->expects($this->never())->method('listarCodigos');
        $app->instance(RepositorioEquipos::class, $repositorio);

        $request = Request::create(
            '/api/validar-equipos',
            'POST',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: '{"codigos":[" ",42]}',
        );
        try {
            $response = $app->make(Kernel::class)->handle($request);
        } finally {
            restore_exception_handler();
            restore_error_handler();
        }

        self::assertSame(422, $response->getStatusCode());
        $errores = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR)['errors'];
        self::assertSame(['codigos.0', 'codigos.1'], array_keys($errores));
    }
}
