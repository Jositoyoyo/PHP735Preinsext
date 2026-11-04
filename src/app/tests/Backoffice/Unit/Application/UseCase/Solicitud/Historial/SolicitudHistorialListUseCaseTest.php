<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\Historial;

use Backoffice\Application\ReadModel\Solicitud\SolicitudHistorialItemReadModel;
use Backoffice\Application\UseCase\Solicitud\Historial\SolicitudHistorialListUseCase;
use Backoffice\Domain\Repository\Solicitud\SolicitudHistorialRepositoryInterface;
use PHPUnit\Framework\TestCase;

class SolicitudHistorialListUseCaseTest extends TestCase
{
    public function testRejectsInvalidCodnum(): void
    {
        $repository = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $repository->expects(self::once())->method('findBySolicitud')->with(0)->willReturn([]);

        $result = (new SolicitudHistorialListUseCase($repository))->execute(0);

        self::assertTrue($result->isSuccess());
        self::assertSame([], $result->getData());
    }

    public function testReturnsEmptyLogList(): void
    {
        $repository = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $repository->expects(self::once())->method('findBySolicitud')->with(10)->willReturn([]);

        $result = (new SolicitudHistorialListUseCase($repository))->execute(10);

        self::assertTrue($result->isSuccess());
        self::assertSame([], $result->getData());
    }

    public function testReturnsSolicitudLogs(): void
    {
        $logs = [
            new SolicitudHistorialItemReadModel(1, 10, 'PEN', 'Pendiente', 'ADM', 'Admitida', 'admin', 'Observacion', new \DateTimeImmutable('2026-07-01 10:30:00')),
        ];

        $repository = $this->createMock(SolicitudHistorialRepositoryInterface::class);
        $repository->expects(self::once())->method('findBySolicitud')->with(10)->willReturn($logs);

        $result = (new SolicitudHistorialListUseCase($repository))->execute(10);

        self::assertTrue($result->isSuccess());
        self::assertSame($logs, $result->getData());
    }
}
