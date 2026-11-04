<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Referencia;

use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Preinsext\Application\UseCase\Referencia\Recordar\ReferenciaRecordarUseCase;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Integration/Application/UseCase/Referencia/ReferenciaRecordarUseCaseIntegrationTest.php --do-not-cache-result
class ReferenciaRecordarUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testQueuesReminderForRegisteredSolicitudFoundInOracle(): void
    {
        $draft = $this->createDraft();
        $draft->setAceptoCondiciones('S');
        $draft->setConsientoImagen('N');
        $draft->setIdiomaFormulario('es');
        $this->solicitudes->registrarSolicitud($draft);

        $codnum = $draft->getCodnum();
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::once())->method('runAsync')->with(self::callback(static function (CommandRequest $request) use ($codnum): bool {
            return $request->toArray() === [
                'php', 'console-app.php', 'preinsext:referencia-enviar-email', '--codnum=' . $codnum,
            ];
        }));

        $result = (new ReferenciaRecordarUseCase($runner, $this->solicitudes))->handle(
            $draft->getTipodoc(),
            $draft->getNumdoc()
        );

        self::assertTrue($result->isSuccess());
        self::assertNotNull($this->solicitudes->findOneUltimaNoBorradorByTipoDocNumDoc(
            $draft->getTipodoc(),
            $draft->getNumdoc()
        ));
    }

    public function testDoesNotQueueReminderWhenOracleHasNoRegisteredSolicitud(): void
    {
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::never())->method('runAsync');
        $result = (new ReferenciaRecordarUseCase($runner, $this->solicitudes))->handle(
            'NIF',
            'NO' . strtoupper(bin2hex(random_bytes(8)))
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('referencia.no_enviada', $result->getMessage());
    }
}
