<?php

namespace Tests\Backoffice\Unit\Application\Service\Presupuesto;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Domain\Entity\Tasa\TasaConceptoPresupuesto;
use PHPUnit\Framework\TestCase;

class PresupuestoPdfViewDataFactoryTest extends TestCase
{
    public function testComposesInstitutionalDataAndBasicSections(): void
    {
        $budget = $this->issuedBudget([
            PresupuestoTestFactory::classifiedLine(null, '1', TasaConceptoPresupuesto::MATRICULA, 'Curso', '710.00'),
            PresupuestoTestFactory::classifiedLine(null, '2', TasaConceptoPresupuesto::ALOJAMIENTO, 'Residencia', '675.00'),
        ]);

        $view = $this->createView($budget);

        self::assertSame('PRE-2026-000001', $view->getNumero());
        self::assertSame(['29 rue Canihac', '33000 Burdeos', 'FRANCIA'], $view->getDestinatarioDireccion());
        self::assertSame('1385.00', $view->getTotal());
        self::assertSame(['MATRICULA', 'ALOJAMIENTO'], array_map(static function ($section) {
            return $section->getCodigo();
        }, $view->getSecciones()));
        self::assertSame('100', $view->getSecciones()[0]->getNumeroHoras());
        self::assertSame('4', $view->getSecciones()[0]->getNumeroSemanas());
    }

    public function testUsesAlternativeCourseDatesAndOmitsCourseMetadata(): void
    {
        $budget = $this->issuedBudget([
            PresupuestoTestFactory::classifiedLine(null, '1', TasaConceptoPresupuesto::MATRICULA, 'Curso', '710.00'),
        ]);
        $solicitud = PresupuestoTestFactory::detail([
            'otra_fecha' => 'S',
            'otra_fecha_inicio' => '2026-07-01',
            'otra_fecha_fin' => '2026-07-15',
        ]);

        $result = (new PresupuestoPdfViewDataFactory())->create($budget, $solicitud);

        self::assertTrue($result->isSuccess(), $result->getMessage());
        $section = $result->getData()->getSecciones()[0];
        self::assertSame('matricula_alternativa', $section->getPerfilColumnas());
        self::assertSame('2026-07-01', $section->getFechaInicio()->format('Y-m-d'));
        self::assertSame('2026-07-15', $section->getFechaFin()->format('Y-m-d'));
        self::assertNull($section->getNumeroHoras());
        self::assertNull($section->getNumeroSemanas());
    }

    public function testKeepsMissingAlternativeCourseDateEmpty(): void
    {
        $budget = $this->issuedBudget([
            PresupuestoTestFactory::classifiedLine(null, '1', TasaConceptoPresupuesto::MATRICULA, 'Curso', '710.00'),
        ]);
        $solicitud = PresupuestoTestFactory::detail([
            'otra_fecha' => 'S',
            'otra_fecha_inicio' => '2026-07-01',
            'otra_fecha_fin' => null,
        ]);

        $result = (new PresupuestoPdfViewDataFactory())->create($budget, $solicitud);

        self::assertTrue($result->isSuccess(), $result->getMessage());
        $section = $result->getData()->getSecciones()[0];
        self::assertSame('2026-07-01', $section->getFechaInicio()->format('Y-m-d'));
        self::assertNull($section->getFechaFin());
        self::assertSame('matricula_alternativa', $section->getPerfilColumnas());
        self::assertNull($section->getNumeroHoras());
        self::assertNull($section->getNumeroSemanas());
    }

    public function testGroupsFourConceptsInStableOrderWithExactSubtotals(): void
    {
        $budget = $this->issuedBudget([
            PresupuestoTestFactory::classifiedLine(null, '4', TasaConceptoPresupuesto::OTRO, 'Seguro', '5.55'),
            PresupuestoTestFactory::classifiedLine(null, '2', TasaConceptoPresupuesto::ALOJAMIENTO, 'Residencia', '20.20'),
            PresupuestoTestFactory::classifiedLine(null, '1', TasaConceptoPresupuesto::MATRICULA, 'Curso', '10.10'),
            PresupuestoTestFactory::classifiedLine(null, '3', TasaConceptoPresupuesto::DIA_EXTRA, 'Día adicional', '3.03'),
        ]);

        $sections = $this->createView($budget)->getSecciones();

        self::assertSame(['MATRICULA', 'ALOJAMIENTO', 'DIA_EXTRA', 'OTRO'], array_map(static function ($section) {
            return $section->getCodigo();
        }, $sections));
        self::assertSame(['10.10', '20.20', '3.03', '5.55'], array_map(static function ($section) {
            return $section->getSubtotal();
        }, $sections));
        self::assertSame(['matricula', 'fechas_importe', 'fechas_importe', 'importe'], array_map(static function ($section) {
            return $section->getPerfilColumnas();
        }, $sections));
        self::assertSame(4, array_sum(array_map(static function ($section): int {
            return count($section->getLineas());
        }, $sections)));
        self::assertSame('2026-06-27', $sections[2]->getFechaInicio()->format('Y-m-d'));
        self::assertSame('2026-08-21', $sections[2]->getFechaFin()->format('Y-m-d'));
    }

    public function testProjectsLegacyLineInOtherWithoutMutatingIt(): void
    {
        $line = PresupuestoTestFactory::manualLine(null, '1', 'Legacy');
        $budget = $this->issuedBudget([$line]);

        $section = $this->createView($budget)->getSecciones()[0];

        self::assertSame('OTRO', $section->getCodigo());
        self::assertNull($line->getConceptoPresupuesto());
    }

    public function testUsesRequestAccommodationDatesWhenSnapshotIsNull(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::classifiedLine(null, '1', TasaConceptoPresupuesto::DIA_EXTRA, 'Día adicional', '10.00'),
        ], [
            'fechaEntradaAlojamiento' => null,
            'fechaSalidaAlojamiento' => null,
        ]);
        $budget->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable('2026-06-02'));

        $section = $this->createView($budget)->getSecciones()[0];

        self::assertSame('2026-06-27', $section->getFechaInicio()->format('Y-m-d'));
        self::assertSame('2026-08-21', $section->getFechaFin()->format('Y-m-d'));
    }

    public function testReturnsFailureForUnknownNonNullConcept(): void
    {
        $line = PresupuestoLinea::create('1', '101', 'Unknown', '1', '10.00', 'UNKNOWN');
        $budget = $this->issuedBudget([$line]);

        $result = (new PresupuestoPdfViewDataFactory())
            ->create($budget, PresupuestoTestFactory::detail());

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.presupuestos.messages.line_invalid', $result->getMessage());
        self::assertNull($result->getData());
    }

    public function testReturnsFailureForBudgetWithoutIssueData(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::classifiedLine(
                null,
                '1',
                TasaConceptoPresupuesto::MATRICULA,
                'Curso',
                '10.00'
            ),
        ]);

        $result = (new PresupuestoPdfViewDataFactory())
            ->create($budget, PresupuestoTestFactory::detail());

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.presupuestos.messages.invalid', $result->getMessage());
        self::assertNull($result->getData());
    }

    private function issuedBudget(array $lines)
    {
        $budget = PresupuestoTestFactory::draft($lines);
        $budget->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable('2026-06-02'));
        return $budget;
    }

    private function createView($budget): PresupuestoPdfViewData
    {
        $result = (new PresupuestoPdfViewDataFactory())
            ->create($budget, PresupuestoTestFactory::detail());

        self::assertTrue($result->isSuccess(), $result->getMessage());
        self::assertInstanceOf(PresupuestoPdfViewData::class, $result->getData());

        return $result->getData();
    }
}
