<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\UpdateDraft;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemorySelectablePresupuestoTasaRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use Backoffice\Application\UseCase\Presupuesto\UpdateDraft\UpdateDraftCommand;
use Backoffice\Application\UseCase\Presupuesto\UpdateDraft\UpdateDraftPresupuestoUseCase;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use PHPUnit\Framework\TestCase;

class UpdateDraftPresupuestoUseCaseTest extends TestCase
{
    public function testBuildsLinesFromAuthoritativeRatesAndAppliesDeletes(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoLinea::reconstitute(
                11, '1', '20', 'Stored', '1', '8.00', 'MATRICULA'
            ),
            PresupuestoTestFactory::manualLine(12, '2', 'Delete'),
        ]);
        $result = $this->useCase($budget, [
            $this->rate(20, 'MATRICULA', 'Current ignored', '9.00'),
            $this->rate(21, 'ALOJAMIENTO', 'New official', '3.50'),
        ])->execute(new UpdateDraftCommand(1, '1', [
            ['id' => '11', 'tasaId' => '20', 'cantidad' => '2', 'descripcion' => 'Tampered', 'precioUnitario' => '1.00'],
            ['id' => '12', '_delete' => '1'],
            ['tasaId' => '21', 'cantidad' => '1', 'descripcion' => 'Tampered', 'precioUnitario' => '999.00'],
        ], '2'));

        self::assertTrue($result->isSuccess());
        self::assertCount(2, $budget->getLineas());
        self::assertSame('Stored', $budget->getLineas()[0]->getDescripcion());
        self::assertSame('8.00', $budget->getLineas()[0]->getPrecioUnitario());
        self::assertSame('New official', $budget->getLineas()[1]->getDescripcion());
        self::assertSame('3.50', $budget->getLineas()[1]->getPrecioUnitario());
        self::assertSame('19.50', $budget->getTotal());
    }

    public function testPreservesSubmittedOrderAndRenumbersLines(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(11, '1'),
            PresupuestoTestFactory::manualLine(12, '2'),
        ]);

        $result = $this->useCase($budget, [
            $this->rate(20, 'MATRICULA', 'Official', '10.00'),
            $this->rate(21, 'ALOJAMIENTO', 'Official', '5.00'),
        ])->execute(new UpdateDraftCommand(1, '1', [
            ['id' => '12', 'tasaId' => '21', 'cantidad' => '1'],
            ['id' => '11', 'tasaId' => '20', 'cantidad' => '1'],
        ], '2'));

        self::assertTrue($result->isSuccess());
        self::assertSame(['12', '11'], array_map(
            static function (PresupuestoLinea $line): string {
                return (string) $line->getId();
            },
            $budget->getLineas()
        ));
        self::assertSame(['1', '2'], array_map(
            static function (PresupuestoLinea $line): string {
                return $line->getOrden();
            },
            $budget->getLineas()
        ));
    }

    public function testNormalizesManualAndLegacyLinkedLines(): void
    {
        $rate = $this->rate(20, 'MATRICULA', 'Official', '15.00');
        foreach ([
            PresupuestoTestFactory::manualLine(11, '1'),
            PresupuestoLinea::reconstitute(11, '1', '20', 'Old', '1', '10.00'),
        ] as $legacyLine) {
            $budget = PresupuestoTestFactory::draft([$legacyLine]);
            $result = $this->useCase($budget, [$rate])->execute(
                new UpdateDraftCommand(1, '1', [[
                    'id' => '11', 'tasaId' => '20', 'cantidad' => '2',
                ]], '1')
            );

            self::assertTrue($result->isSuccess());
            self::assertSame('MATRICULA', $budget->getLineas()[0]->getConceptoPresupuesto());
            self::assertSame('Official', $budget->getLineas()[0]->getDescripcion());
            self::assertSame('30.00', $budget->getTotal());
        }
    }

    public function testRejectsUnknownAndDuplicateLineIdentifiers(): void
    {
        foreach ([['99'], ['11', '11']] as $ids) {
            $budget = PresupuestoTestFactory::draft([
                PresupuestoTestFactory::manualLine(11, '1'),
            ]);
            $rows = [];
            foreach ($ids as $id) {
                $rows[] = ['id' => $id, 'tasaId' => '20', 'cantidad' => '1'];
            }
            try {
                $this->useCase($budget, [$this->rate(20)])->execute(
                    new UpdateDraftCommand(1, '1', $rows, '1')
                );
                self::fail('Invalid line identifiers must be rejected.');
            } catch (InvalidPresupuestoException $exception) {
                self::assertSame('backoffice.presupuestos.messages.line_id_invalid', $exception->getMessage());
            }
            self::assertSame('1', $budget->getRowVersion());
        }
    }

    public function testRejectsMissingDuplicateAndUnavailableRatesWithoutWriting(): void
    {
        $cases = [
            [[['tasaId' => '', 'cantidad' => '1']], 'rate_required'],
            [[['tasaId' => '20', 'cantidad' => '1'], ['tasaId' => '20', 'cantidad' => '1']], 'rate_duplicate'],
            [[['tasaId' => '99', 'cantidad' => '1']], 'rate_unavailable'],
        ];
        foreach ($cases as $case) {
            $budget = PresupuestoTestFactory::draft();
            try {
                $this->useCase($budget, [$this->rate(20)])->execute(
                    new UpdateDraftCommand(1, '1', $case[0], '1')
                );
                self::fail('Invalid rates must be rejected.');
            } catch (InvalidPresupuestoException $exception) {
                self::assertSame('backoffice.presupuestos.messages.' . $case[1], $exception->getMessage());
            }
            self::assertSame('1', $budget->getRowVersion());
            self::assertSame([], $budget->getLineas());
        }
    }

    public function testCanSaveEmptyDraftAfterDeletingOnlyLine(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(11, '1'),
        ]);
        $result = $this->useCase($budget, [])->execute(
            new UpdateDraftCommand(1, '1', [['id' => '11', '_delete' => '1']], '1')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame([], $budget->getLineas());
    }

    private function useCase($budget, array $rates): UpdateDraftPresupuestoUseCase
    {
        return new UpdateDraftPresupuestoUseCase(
            new InMemoryBudgetRepository($budget),
            new ImmediateTransactionManager(),
            new InMemorySelectablePresupuestoTasaRepository($rates)
        );
    }

    private function rate(
        int $id,
        string $concept = 'MATRICULA',
        string $description = 'Official',
        string $amount = '10.00'
    ): SelectablePresupuestoTasaReadModel {
        return new SelectablePresupuestoTasaReadModel($id, $concept, $description, $amount);
    }
}
