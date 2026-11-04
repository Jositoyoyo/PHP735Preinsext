<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudNuevaActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testCreatesDraftThatCanBeReadBackFromOracle(): void
    {
        $numdoc = 'IT' . strtoupper(bin2hex(random_bytes(8)));
        $result = (new SolicitudNuevaActionUseCase($this->solicitudes))->handle(
            new SolicitudNuevaCommand('NIF', $numdoc, '2027', 'en')
        );
        self::assertTrue($result->isSuccess());
        $codnum = (string) $result->getData();
        $this->trackSolicitud($codnum);

        $persisted = $this->solicitudes->findOneByCodnum($codnum);
        self::assertNotNull($persisted);
        self::assertSame($numdoc, $persisted->getNumdoc());
        self::assertSame('2027', $persisted->getAnyAnyaca());
        self::assertSame('B', $persisted->getIdEstado());
        self::assertSame('en', $persisted->getIdiomaFormulario());
    }

    public function testRejectsMissingIdentityWithoutCreatingSolicitud(): void
    {
        $result = (new SolicitudNuevaActionUseCase($this->solicitudes))->handle(
            new SolicitudNuevaCommand('', '', '2027', 'es')
        );
        self::assertFalse($result->isSuccess());
        self::assertSame('common.usuario_no_encontrado', $result->getMessage());
    }
}
