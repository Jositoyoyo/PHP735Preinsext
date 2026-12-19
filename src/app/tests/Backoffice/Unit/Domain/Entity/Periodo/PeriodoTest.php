<?php

namespace Tests\Backoffice\Unit\Domain\Entity\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException;
use PHPUnit\Framework\TestCase;

class PeriodoTest extends TestCase
{
    /** @dataProvider invalidData */
    public function testInvalidNewPeriodIsRejected(string $description, string $from, string $to, string $year): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Periodo::add($description, $from, $to, $year);
    }

    public function invalidData(): array
    {
        return [
            ['', '2026-01-01', '2026-12-31', '2026-27'],
            ['Periodo', '2026-01-01', '2026-12-31', '2026'],
            ['Periodo', '2026-02-30', '2026-12-31', '2026-27'],
            ['Periodo', '2026-12-31', '2026-01-01', '2026-27'],
        ];
    }

    public function testUpdatingRetainsIdentityAndState(): void
    {
        $period = new Periodo('7', 'Antiguo', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026-27', true);
        $updated = $period->actualizar('Nuevo', '2027-01-01', '2027-12-31', '2027-28', false);
        self::assertSame('7', $updated->getCodnum());
        self::assertTrue($updated->isAbierto());
        self::assertSame('2027-28', $updated->getAnyoAcademico());
        self::assertSame('2026-27', $period->getAnyoAcademico());
    }

    public function testCannotChangeYearWhenTypesExist(): void
    {
        $period = new Periodo('7', 'Periodo', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026-27', false);
        $this->expectException(PeriodoTieneTiposCursoException::class);
        $period->actualizar('Periodo', '2026-01-01', '2026-12-31', '2027-28', true);
    }
}
