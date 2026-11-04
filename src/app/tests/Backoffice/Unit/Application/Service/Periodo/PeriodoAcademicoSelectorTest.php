<?php

namespace Tests\Backoffice\Unit\Application\Service\Periodo;

use Backoffice\Application\Service\Periodo\PeriodoAcademicoSelector;
use Backoffice\Domain\Entity\Periodo\Periodo;
use PHPUnit\Framework\TestCase;

class PeriodoAcademicoSelectorTest extends TestCase
{
    public function testSelectReturnsNullWhenThereAreNoPeriodos(): void
    {
        self::assertNull((new PeriodoAcademicoSelector())->select([]));
    }

    public function testSelectPrefersRequestedPeriodoOverStoredAndOpenPeriodo(): void
    {
        $periodos = [
            $this->periodo(1, false),
            $this->periodo(2, true),
            $this->periodo(3, false),
        ];

        $selected = (new PeriodoAcademicoSelector())->select($periodos, 3, 2);

        self::assertSame('3', $selected->getCodnum());
    }

    public function testSelectFallsBackToStoredThenOpenThenFirstPeriodo(): void
    {
        $periodos = [
            $this->periodo(1, false),
            $this->periodo(2, true),
            $this->periodo(3, false),
        ];

        self::assertSame('3', (new PeriodoAcademicoSelector())->select($periodos, 99, 3)->getCodnum());
        self::assertSame('2', (new PeriodoAcademicoSelector())->select($periodos, 99, 98)->getCodnum());
        self::assertSame('1', (new PeriodoAcademicoSelector())->select([$this->periodo(1, false), $this->periodo(2, false)])->getCodnum());
    }

    public function testPeriodoKeepsDescriptionAndAcademicYear(): void
    {
        $periodo = $this->periodo(1, true, 'Abierto');

        self::assertSame('Abierto', $periodo->getDescripcion());
        self::assertSame('2026', $periodo->getAnyoAcademico());
    }

    private function periodo(int $codnum, bool $abierto, string $descripcion = 'Periodo'): Periodo
    {
        return new Periodo(
            $codnum,
            $descripcion,
            new \DateTimeImmutable('2026-01-01'),
            new \DateTimeImmutable('2026-12-31'),
            '2026',
            $abierto
        );
    }
}
