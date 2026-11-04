<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Integration/Application/UseCase/Solicitud/SolicitudAlojamientoActionUseCaseIntegrationTest.php --do-not-cache-result
class SolicitudAlojamientoActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testValidatesAndPersistsAccommodationChoice(): void
    {
        $draft = $this->createDraft();
        $tipo = $this->activeAccommodationType();
        $command = new SolicitudAlojamientoCommand([
            'aloj_check' => '1', 'aloj_tipo' => $tipo, 'aloj_fini' => '2035-07-01', 'aloj_ffin' => '2035-07-15',
        ], $draft->getCodnum());
        $result = (new SolicitudAlojamientoActionUseCase($this->solicitudes, $this->validator()))->handle($command);

        self::assertTrue($result->isSuccess(), $result->getMessage());
        $persisted = $this->solicitudes->findOneByCodnum($draft->getCodnum());
        self::assertSame('S', $persisted->getAlojCheck());
        self::assertSame($tipo, $persisted->getAlojTipo());
        self::assertSame('2035-07-01', $persisted->getAlojFini()->format('Y-m-d'));
    }

    public function testRejectsAccommodationWithoutAnOptionAndDoesNotPersist(): void
    {
        $draft = $this->createDraft();
        $result = (new SolicitudAlojamientoActionUseCase($this->solicitudes, $this->validator()))->handle(
            new SolicitudAlojamientoCommand([], $draft->getCodnum())
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertNull($this->solicitudes->findOneByCodnum($draft->getCodnum())->getAlojTipo());
    }
}
