<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Open;

use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class OpenPeriodoUseCaseTest extends TestCase
{
    public function testRejectsMissingPeriodWithoutOpeningIt(): void
    {
        /** @var object */
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(99)->willReturn(null);
        $repository->expects(self::never())->method('findOpen');
        $repository->expects(self::never())->method('open');

        $result = (new OpenPeriodoUseCase($repository))->execute(new OpenPeriodoCommand(99));

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.periodos.messages.not_found', $result->getMessage());
    }

    public function testRejectsOpeningWhenAnotherPeriodIsOpen(): void
    {
        $periodo = $this->periodo(5, false);
        $openPeriodo = $this->periodo(4, true);
         /** @var object */
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(5)->willReturn($periodo);
        $repository->expects(self::once())->method('findOpen')->willReturn([$openPeriodo]);
        $repository->expects(self::never())->method('open');

        $result = (new OpenPeriodoUseCase($repository))->execute(new OpenPeriodoCommand(5));

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.periodos.messages.open_period_exists', $result->getMessage());
    }

    public function testOpensExistingPeriodWhenThereAreNoOpenPeriods(): void
    {
        $periodo = $this->periodo(5, false);
         /** @var object */
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(5)->willReturn($periodo);
        $repository->expects(self::once())->method('findOpen')->willReturn([]);
        $repository->expects(self::once())->method('open')->with(5);

        $result = (new OpenPeriodoUseCase($repository))->execute(new OpenPeriodoCommand(5));

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->getData());
    }

    private function periodo(int $codnum, bool $abierto): Periodo
    {
        return new Periodo(
            $codnum,
            'Periodo 2026',
            new \DateTimeImmutable('2026-01-01'),
            new \DateTimeImmutable('2026-12-31'),
            '2026',
            $abierto
        );
    }
}
