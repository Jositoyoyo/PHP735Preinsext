<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Get;

use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Periodo\PeriodoDetailReadModel;
use Backoffice\Application\UseCase\Periodo\Get\GetPeriodoUseCase;
use PHPUnit\Framework\TestCase;

class GetPeriodoUseCaseTest extends TestCase
{
    public function testGetPeriodoReturnsDetailOrNotFound(): void
    {
        $detail = new PeriodoDetailReadModel(
            5, 'Periodo 2026', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026', true
        );
        $repository = $this->createMock(PeriodoDetailRepositoryInterface::class);
        $repository->expects(self::exactly(2))->method('findById')
            ->withConsecutive([5], [99])->willReturnOnConsecutiveCalls($detail, null);

        $useCase = new GetPeriodoUseCase($repository);

        self::assertSame($detail, $useCase->execute(5)->getData());
        self::assertSame('backoffice.periodos.messages.not_found', $useCase->execute(99)->getMessage());
    }
}
