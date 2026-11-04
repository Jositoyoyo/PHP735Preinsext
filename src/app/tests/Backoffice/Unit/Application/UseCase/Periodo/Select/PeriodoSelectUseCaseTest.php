<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Select;

use Backoffice\Application\UseCase\Periodo\Select\PeriodoSelectUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class PeriodoSelectUseCaseTest extends TestCase
{
    public function testSelectsExistingPeriod(): void
    {
        $periodo = $this->periodo(5, '2026');
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(5)->willReturn($periodo);

        $result = (new PeriodoSelectUseCase($repository))->execute(5);

        self::assertTrue($result->isSuccess());
        self::assertSame($periodo, $result->getData());
    }

    public function testRejectsMissingPeriod(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(99)->willReturn(null);

        $result = (new PeriodoSelectUseCase($repository))->execute(99);

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.periodos.messages.not_found', $result->getMessage());
    }

    private function periodo(int $codnum, string $anyo): Periodo
    {
        return new Periodo(
            $codnum,
            'Periodo ' . $anyo,
            new \DateTimeImmutable($anyo . '-01-01'),
            new \DateTimeImmutable($anyo . '-12-31'),
            $anyo,
            false
        );
    }
}
