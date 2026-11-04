<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\Get;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoEnvioRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;
use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use Backoffice\Application\UseCase\Presupuesto\Get\GetPresupuestoUseCase;
use PHPUnit\Framework\TestCase;

class GetPresupuestoUseCaseTest extends TestCase
{
    public function testLoadsSelectableRatesForTheBudgetAcademicYear(): void
    {
        $budget = PresupuestoTestFactory::draft([], ['anyoAcademico' => '2027-28']);
        $rates = [new SelectablePresupuestoTasaReadModel('7', 'MATRICULA', 'Course', '10.00')];
        $rateRepository = $this->createMock(SelectablePresupuestoTasaRepositoryInterface::class);
        $rateRepository->expects(self::once())
            ->method('findByAcademicYear')
            ->with('2027-28')
            ->willReturn($rates);
        $documents = $this->createMock(PresupuestoDocumentRepositoryInterface::class);
        $documents->method('findByPresupuestoId')->willReturn(null);
        $sends = $this->createMock(PresupuestoEnvioRepositoryInterface::class);
        $sends->method('findByPresupuestoId')->willReturn([]);
        $details = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $details->method('findByCodnum')->willReturn(PresupuestoTestFactory::detail());

        $result = (new GetPresupuestoUseCase(
            new InMemoryBudgetRepository($budget),
            $documents,
            $sends,
            $rateRepository,
            $details
        ))->execute('1');

        self::assertTrue($result->isSuccess());
        self::assertSame($rates, $result->getData()->getTasas());
        self::assertSame($rates[0], $result->getData()->getRateById()['7']);
    }
}
