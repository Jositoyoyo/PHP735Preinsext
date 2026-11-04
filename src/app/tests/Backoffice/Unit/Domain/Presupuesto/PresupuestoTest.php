<?php

namespace Tests\Backoffice\Unit\Domain\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use PHPUnit\Framework\TestCase;

class PresupuestoTest extends TestCase
{
    public function testEmptyDraftHasZeroTotalsAndCannotBeIssued(): void
    {
        $budget = $this->draft([]);

        self::assertSame('0.00', $budget->getSubtotal());
        self::assertSame('0.00', $budget->getDescuentos());
        self::assertSame('0.00', $budget->getTotal());

        $this->expectException(InvalidPresupuestoException::class);
        $this->expectExceptionMessage('backoffice.presupuestos.messages.issue_blocked');
        $budget->issue('PRE-2026-000001', '1', '1', new \DateTimeImmutable());
    }

    public function testSumsEveryLineAndNeverAppliesDiscounts(): void
    {
        $budget = $this->draft([
            PresupuestoLinea::create('1', null, 'Course', '1', '100.00'),
            PresupuestoLinea::create('2', '8', 'Extra', '2', '10.25'),
        ]);

        self::assertSame('120.50', $budget->getSubtotal());
        self::assertSame('0.00', $budget->getDescuentos());
        self::assertSame('120.50', $budget->getTotal());
    }

    public function testIssuedBudgetIsNotEditable(): void
    {
        $budget = $this->draft([
            PresupuestoLinea::create('1', null, 'Course', '1', '100.00'),
        ]);
        $budget->issue('PRE-2026-000001', '1', '1', new \DateTimeImmutable());

        self::assertSame('EMITIDO', $budget->getEstado());
        $this->expectException(InvalidPresupuestoException::class);
        $budget->replaceDraft([], '2', '1', new \DateTimeImmutable());
    }

    public function testIssuedBudgetCanBeUnlocked(): void
    {
        $budget = $this->draft([
            PresupuestoLinea::create('1', null, 'Course', '1', '100.00'),
        ]);
        $budget->issue('PRE-2026-000001', '1', '1', new \DateTimeImmutable());

        $budget->unlock('2', '2', new \DateTimeImmutable());

        self::assertSame('BORRADOR', $budget->getEstado());
        self::assertSame('3', $budget->getRowVersion());
        self::assertSame('2', $budget->getActualizadoPor());
    }

    public function testOnlyIssuedBudgetCanBeUnlocked(): void
    {
        $budget = $this->draft([]);

        $this->expectException(InvalidPresupuestoException::class);
        $this->expectExceptionMessage(
            'backoffice.presupuestos.messages.unlock_not_allowed'
        );
        $budget->unlock('1', '2', new \DateTimeImmutable());
    }

    public function testRevisionCopiesCurrentLineFieldsWithNewIdentity(): void
    {
        $budget = $this->draft([
            PresupuestoLinea::reconstitute(
                12,
                '1',
                '9',
                'Line',
                '3',
                '1.50',
                'MATRICULA'
            ),
        ]);
        $budget->issue('PRE-2026-000001', '1', '1', new \DateTimeImmutable());

        $revision = $budget->createRevision('2', new \DateTimeImmutable());
        $line = $revision->getLineas()[0];

        self::assertSame('PRE-2026-000001', $revision->getNumero());
        self::assertSame('2', $revision->getVersion());
        self::assertSame('BORRADOR', $revision->getEstado());
        self::assertNull($line->getId());
        self::assertSame('9', $line->getTasaId());
        self::assertSame('MATRICULA', $line->getConceptoPresupuesto());
        self::assertSame('Line', $line->getDescripcion());
        self::assertSame('3', $line->getCantidad());
        self::assertSame('1.50', $line->getPrecioUnitario());
        self::assertSame('4.50', $line->getImporte());
    }

    public function testReplaceDraftRequiresCompleteDistinctRateSnapshots(): void
    {
        foreach ([
            [PresupuestoLinea::create('1', null, 'Manual', '1', '1.00')],
            [
                PresupuestoLinea::create('1', '8', 'One', '1', '1.00', 'MATRICULA'),
                PresupuestoLinea::create('2', '8', 'Two', '1', '2.00', 'ALOJAMIENTO'),
            ],
        ] as $invalidLines) {
            $budget = $this->draft([]);
            try {
                $budget->replaceDraft(
                    $invalidLines,
                    '1',
                    '1',
                    new \DateTimeImmutable()
                );
                self::fail('Expected invalid presupuesto exception.');
            } catch (InvalidPresupuestoException $exception) {
                self::assertSame('1', $budget->getRowVersion());
            }
        }
    }

    public function testOnlyEntityIdentifiersUseIntegerType(): void
    {
        $line = PresupuestoLinea::reconstitute(
            12,
            '1',
            '9',
            'Line',
            '3',
            '1.50'
        );
        $budget = $this->draft([$line]);
        $budget->assignId(7);

        self::assertIsString($budget->getId());
        self::assertIsString($budget->getSolicitudId());
        self::assertIsString($budget->getVersion());
        self::assertIsString($budget->getRowVersion());
        self::assertIsString($budget->getCreadoPor());
        self::assertIsString($line->getId());
        self::assertIsString($line->getOrden());
        self::assertIsString($line->getTasaId());
        self::assertIsString($line->getCantidad());
    }

    private function draft(array $lines): Presupuesto
    {
        return Presupuesto::createDraft(
            '10',
            '2026-27',
            'Student',
            'student@example.test',
            'es',
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            $lines,
            '1',
            new \DateTimeImmutable('2026-07-24 10:00:00')
        );
    }
}
