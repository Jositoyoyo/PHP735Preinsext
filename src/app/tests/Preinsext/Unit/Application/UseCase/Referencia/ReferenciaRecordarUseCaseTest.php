<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Referencia;

use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use PHPUnit\Framework\TestCase;
use Preinsext\Application\UseCase\Referencia\Recordar\ReferenciaRecordarUseCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Application/Referencia/ReferenciaRecordarUseCaseTest.php --do-not-cache-result
class ReferenciaRecordarUseCaseTest extends TestCase
{
    public function testQueuesReferenceReminderForLatestNonDraftApplication(): void
    {
        $solicitud = $this->createMock(Solicitud::class);
        $solicitud->method('getCodnum')->willReturn('42');

        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneUltimaNoBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678A')
            ->willReturn($solicitud);

        $commandRunner = $this->createMock(CommandRunnerInterface::class);
        $commandRunner->expects(self::once())
            ->method('runAsync')
            ->with(self::callback(static function (CommandRequest $command): bool {
                return $command->toArray() === [
                    'php',
                    'console-app.php',
                    'preinsext:referencia-enviar-email',
                    '--codnum=42',
                ];
            }));

        $result = (new ReferenciaRecordarUseCase($commandRunner, $repository))
            ->handle('NIF', '12345678A');

        self::assertTrue($result->isSuccess());
    }

    public function testRejectsMissingApplicationWithoutQueuingCommand(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneUltimaNoBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678A')
            ->willReturn(null);

        $commandRunner = $this->createMock(CommandRunnerInterface::class);
        $commandRunner->expects(self::never())->method('runAsync');

        $result = (new ReferenciaRecordarUseCase($commandRunner, $repository))
            ->handle('NIF', '12345678A');

        self::assertTrue($result->isFailure());
        self::assertSame('referencia.no_enviada', $result->getMessage());
    }

    public function testReturnsInvalidWhenAsyncCommandCannotBeStarted(): void
    {
        $solicitud = $this->createMock(Solicitud::class);
        $solicitud->method('getCodnum')->willReturn('42');

        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneUltimaNoBorradorByTipoDocNumDoc')->willReturn($solicitud);

        $commandRunner = $this->createMock(CommandRunnerInterface::class);
        $commandRunner->expects(self::once())
            ->method('runAsync')
            ->willThrowException(new \RuntimeException('Cannot start process'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Cannot start process');
        (new ReferenciaRecordarUseCase($commandRunner, $repository))->handle('NIF', '12345678A');
    }
}
