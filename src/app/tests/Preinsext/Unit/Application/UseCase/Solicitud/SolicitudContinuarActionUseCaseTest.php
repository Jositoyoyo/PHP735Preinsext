<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Application/Solicitud/SolicitudContinuarActionUseCaseTest.php --do-not-cache-result
class SolicitudContinuarActionUseCaseTest extends TestCase
{
    public function testReturnsNotFoundWhenThereIsNoDraft(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678Z')
            ->willReturn(null);

        $result = (new SolicitudContinuarActionUseCase($repository))->handle(
            new SolicitudContinuarCommand('NIF', '12345678Z')
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.borrador_no_encontrado', $result->getMessage());
    }

    public function testReturnsExistingDraft(): void
    {
        $draft = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678Z')
            ->willReturn($draft);

        $result = (new SolicitudContinuarActionUseCase($repository))->handle(
            new SolicitudContinuarCommand('NIF', '12345678Z')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame($draft, $result->getData());
    }
}
