<?php

namespace Tests\Preinsext\Unit\Application\Service\PeriodoAcademico;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;
use Preinsext\Application\ReadModel\PeriodoReadModel;
use Preinsext\Application\Service\PeriodoAcademico\PeriodoAcademicoAvailabilityService;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Application/Service/PeriodoAcademico/PeriodoAcademicoAvailabilityServiceTest.php --do-not-cache-result
class PeriodoAcademicoAvailabilityServiceTest extends TestCase
{
    public function testCannotCreateWhenPeriodDoesNotExist(): void
    {
        $periodos = $this->repositoryReturning(null);

        self::assertFalse((new PeriodoAcademicoAvailabilityService($periodos))->canCreateNewSolicitudes());
    }

    public function testCannotCreateWhenPeriodIsClosed(): void
    {
        $periodos = $this->repositoryReturning(
            $this->periodo('N', new \DateTimeImmutable('+1 year'))
        );

        self::assertFalse((new PeriodoAcademicoAvailabilityService($periodos))->canCreateNewSolicitudes());
    }

    public function testCannotCreateWhenOpenPeriodIsExpired(): void
    {
        $periodos = $this->repositoryReturning(
            $this->periodo('S', new \DateTimeImmutable('yesterday'))
        );

        self::assertFalse((new PeriodoAcademicoAvailabilityService($periodos))->canCreateNewSolicitudes());
    }

    public function testCanCreateWhenOpenPeriodEndsToday(): void
    {
        $periodos = $this->repositoryReturning(
            $this->periodo('S', new \DateTimeImmutable('today'))
        );

        self::assertTrue((new PeriodoAcademicoAvailabilityService($periodos))->canCreateNewSolicitudes());
    }

    public function testCanCreateWhenOpenPeriodEndsInTheFuture(): void
    {
        $periodos = $this->repositoryReturning(
            $this->periodo(' S ', new \DateTimeImmutable('+1 year'))
        );

        self::assertTrue((new PeriodoAcademicoAvailabilityService($periodos))->canCreateNewSolicitudes());
    }

    private function repositoryReturning(?PeriodoReadModel $periodo): PeriodoAcademicoRepositoryInterface
    {
        $periodos = $this->createMock(PeriodoAcademicoRepositoryInterface::class);
        $periodos->expects(self::once())->method('findLatest')->willReturn($periodo);

        return $periodos;
    }

    private function periodo(string $abierto, \DateTimeInterface $fechaHasta): PeriodoReadModel
    {
        return new PeriodoReadModel(
            '1',
            'Periodo de prueba',
            new \DateTimeImmutable('-1 year'),
            $fechaHasta,
            '2026/27',
            $abierto
        );
    }
}
