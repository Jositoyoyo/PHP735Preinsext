<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Panel;

use Backoffice\Application\UseCase\Panel\PanelViewUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class PanelViewUseCaseTest extends TestCase
{
    public function testReturnsRequestedPeriodWhenItExists(): void
    {
        $periodo = $this->periodo(2, '2026');
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findAll')->willReturn([$periodo]);
        $repository->expects(self::never())->method('findLatest');

        $result = (new PanelViewUseCase($repository))->execute(2);

        self::assertTrue($result->isSuccess());
        self::assertSame($periodo, $result->getData()['periodo']);
        self::assertSame([$periodo], $result->getData()['periodos']);
    }

    public function testNoPeriodIsSelectedAutomatically(): void
    {
        $latest = $this->periodo(3, '2027');
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::never())->method('findById');
        $repository->expects(self::never())->method('findLatest');
        $repository->expects(self::once())->method('findAll')->willReturn([$latest]);

        $result = (new PanelViewUseCase($repository))->execute(null);

        self::assertTrue($result->isSuccess());
        self::assertNull($result->getData()['periodo']);
        self::assertSame([$latest], $result->getData()['periodos']);
    }

    public function testReturnsNullDataWhenRequestedPeriodDoesNotExist(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::never())->method('findById');
        $repository->expects(self::once())->method('findAll')->willReturn([]);
        $repository->expects(self::never())->method('findLatest');

        $result = (new PanelViewUseCase($repository))->execute(99);

        self::assertTrue($result->isSuccess());
        self::assertNull($result->getData()['periodo']);
        self::assertSame([], $result->getData()['periodos']);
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
