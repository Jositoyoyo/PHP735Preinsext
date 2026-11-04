<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudContinuarActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testFindsExistingDraftThroughOracle(): void
    {
        $draft = $this->createDraft();
        $result = (new SolicitudContinuarActionUseCase($this->solicitudes))->handle(
            new SolicitudContinuarCommand($draft->getTipodoc(), $draft->getNumdoc())
        );

        self::assertTrue($result->isSuccess());
        self::assertSame($draft->getCodnum(), $result->getData()->getCodnum());
    }

    public function testReturnsFailureWhenNoDraftMatchesIdentity(): void
    {
        $result = (new SolicitudContinuarActionUseCase($this->solicitudes))->handle(
            new SolicitudContinuarCommand('NIF', 'NO' . strtoupper(bin2hex(random_bytes(8))))
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.borrador_no_encontrado', $result->getMessage());
    }
}
