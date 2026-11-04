<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudRegistrarActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testRegistersDraftInOracleAndQueuesEmailCommand(): void
    {
        $draft = $this->createDraft();
        $codnum = $draft->getCodnum();
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::once())->method('runAsync')->with(self::callback(static function (CommandRequest $request) use ($codnum): bool {
            return $request->toArray() === [
                'php', 'console-app.php', 'preinsext:solicitud-registro-email', '--codnum=' . $codnum,
            ];
        }));

        $result = (new SolicitudRegistrarActionUseCase($this->validator(), $this->solicitudes, $runner))->handle(
            new SolicitudRegistrarCommand($draft->getCodnum(), 'es', ['acepto_condiciones' => '1', 'consiento_imagen' => '1'])
        );

        self::assertTrue($result->isSuccess(), $result->getMessage());
        $persisted = $this->solicitudes->findOneByCodnum($draft->getCodnum());
        self::assertSame('S', $persisted->getAceptoCondiciones());
        self::assertSame('S', $persisted->getConsientoImagen());
        self::assertNotSame('B', $persisted->getIdEstado());
    }

    public function testRejectsMissingAcceptanceAndKeepsDraftInDatabase(): void
    {
        $draft = $this->createDraft();
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::never())->method('runAsync');
        $result = (new SolicitudRegistrarActionUseCase($this->validator(), $this->solicitudes, $runner))->handle(
            new SolicitudRegistrarCommand($draft->getCodnum(), 'es')
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertSame('B', $this->solicitudes->findOneByCodnum($draft->getCodnum())->getIdEstado());
    }
}
