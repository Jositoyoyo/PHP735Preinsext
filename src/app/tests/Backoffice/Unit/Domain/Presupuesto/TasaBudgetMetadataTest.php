<?php

namespace Tests\Backoffice\Unit\Domain\Presupuesto;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Exception\InvalidTasaException;
use PHPUnit\Framework\TestCase;

class TasaBudgetMetadataTest extends TestCase
{
    public function testClassificationContainsOnlyConceptAndScope(): void
    {
        $rate = Tasa::manual(
            'C001',
            '2026-27',
            'Matrícula',
            '100.00',
            null,
            null,
            'MATRICULA',
            'CEFE'
        );

        self::assertSame('MATRICULA', $rate->getConceptoPresupuesto());
        self::assertSame('CEFE', $rate->getAmbitoPresupuesto());
        self::assertFalse((new \ReflectionClass(Tasa::class))->hasProperty('tipoCursoCodigo'));
        self::assertFalse((new \ReflectionClass(Tasa::class))->hasProperty('alojamientoTipo'));
        self::assertFalse((new \ReflectionClass(Tasa::class))->hasProperty('numSemanas'));
    }

    public function testRequiresBothClassificationValuesOrNeither(): void
    {
        $this->expectException(InvalidTasaException::class);

        Tasa::manual(
            'C001',
            '2026-27',
            'Matrícula',
            '100.00',
            null,
            null,
            'MATRICULA',
            null
        );
    }

    public function testSynchronizationPreservesClassification(): void
    {
        $rate = Tasa::imported(
            '1',
            'C001',
            '2026-27',
            'Original',
            '100.00',
            'Original'
        );
        $rate->classifyForBudget('DIA_EXTRA', 'GENERAL');
        $rate->synchronize(
            'Cambiada',
            '110.00',
            'Changed',
            new \DateTimeImmutable()
        );

        self::assertSame('DIA_EXTRA', $rate->getConceptoPresupuesto());
        self::assertSame('GENERAL', $rate->getAmbitoPresupuesto());
    }

    public function testClassificationReportsChangesAndKeepsDateWhenRepeated(): void
    {
        $createdAt = new \DateTimeImmutable('2026-07-31 09:00:00');
        $classifiedAt = new \DateTimeImmutable('2026-07-31 10:00:00');
        $repeatedAt = new \DateTimeImmutable('2026-07-31 11:00:00');
        $rate = Tasa::imported(
            '1',
            'C001',
            '2026-27',
            'Matrícula',
            '100.00',
            'Tuition',
            $createdAt
        );

        self::assertTrue($rate->classifyForBudget(' MATRICULA ', ' CEFE ', $classifiedAt));
        self::assertSame($classifiedAt, $rate->getFechaActualizacion());
        self::assertFalse($rate->classifyForBudget('MATRICULA', 'CEFE', $repeatedAt));
        self::assertSame($classifiedAt, $rate->getFechaActualizacion());
    }

    public function testPartialClassificationDoesNotMutateExistingPair(): void
    {
        $rate = Tasa::manual(
            'C001',
            '2026-27',
            'Matrícula',
            '100.00',
            null,
            null,
            'MATRICULA',
            'CEFE'
        );

        try {
            $rate->classifyForBudget('ALOJAMIENTO', null);
            self::fail('A partial classification must be rejected.');
        } catch (InvalidTasaException $exception) {
            self::assertSame(
                'backoffice.tasas.messages.budget_metadata_invalid',
                $exception->getMessage()
            );
        }

        self::assertSame('MATRICULA', $rate->getConceptoPresupuesto());
        self::assertSame('CEFE', $rate->getAmbitoPresupuesto());
    }

    public function testReconstitutionKeepsLegacyScopeReadable(): void
    {
        $now = new \DateTimeImmutable('2026-07-31 09:00:00');
        $rate = Tasa::reconstitute(
            1,
            '10',
            'C001',
            '2026-27',
            'Matrícula',
            'Tuition',
            '100.00',
            'UXXI',
            $now,
            $now,
            $now,
            'MATRICULA',
            'TIPO_CURSO'
        );

        self::assertSame('TIPO_CURSO', $rate->getAmbitoPresupuesto());
    }

    public function testHomonymousDataRemainsInOtherModules(): void
    {
        self::assertTrue((new \ReflectionClass(Curso::class))->hasProperty('numSemanas'));
        self::assertTrue(
            (new \ReflectionClass(Presupuesto::class))->hasProperty('tipoCursoCodigo')
        );
        self::assertTrue(
            (new \ReflectionClass(Presupuesto::class))->hasProperty('alojamientoTipo')
        );
        self::assertTrue(
            (new \ReflectionClass(SolicitudDetailReadModel::class))->hasProperty('cursoNumSemanas')
        );
        self::assertTrue(
            (new \ReflectionClass(SolicitudDetailReadModel::class))->hasProperty('alojTipoCodigo')
        );
    }
}
