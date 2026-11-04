<?php

namespace Tests\Backoffice\Unit\Domain\Entity;

use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Entity\Tasa\TasaOrigin;
use Backoffice\Domain\Exception\InvalidTasaException;
use PHPUnit\Framework\TestCase;

class TasaTest extends TestCase
{
    public function testCreatesManualTasaWithOptionalEnglishDescription(): void
    {
        $tasa = Tasa::manual(
            'A001',
            '2026-27',
            'Matrícula',
            '10,5',
            '  Tuition fee  '
        );

        self::assertSame('10.50', $tasa->getImporte());
        self::assertSame('Tuition fee', $tasa->getDescripcionIngles());
        self::assertSame(TasaOrigin::MANUAL, $tasa->getOrigen());
        self::assertNull($tasa->getUxxiId());
        self::assertNull($tasa->getFechaImportacion());
    }

    public function testNormalizesEmptyEnglishDescriptionToNull(): void
    {
        $tasa = Tasa::manual('A001', '2026-27', 'Matrícula', '10.00', '  ');

        self::assertNull($tasa->getDescripcionIngles());
    }

    public function testDoesNotExposeRetiredPropertiesOrGetters(): void
    {
        $reflection = new \ReflectionClass(Tasa::class);

        foreach ($this->retiredPropertyNames() as $property) {
            self::assertFalse($reflection->hasProperty($property));
            self::assertFalse($reflection->hasMethod('get' . ucfirst($property)));
        }
    }

    /**
     * @dataProvider invalidAmountProvider
     */
    public function testRejectsInvalidAmount(string $amount): void
    {
        $this->expectException(InvalidTasaException::class);

        Tasa::manual('A001', '2026-27', 'Matrícula', $amount);
    }

    public function invalidAmountProvider(): array
    {
        return [
            ['-1'],
            ['1.234'],
            ['texto'],
            ['10000000000.00'],
        ];
    }

    public function testRejectsEnglishDescriptionLongerThanSeventyFiveCharacters(): void
    {
        $this->expectException(InvalidTasaException::class);

        Tasa::manual('A001', '2026-27', 'Matrícula', '20.00', str_repeat('x', 76));
    }

    public function testImportedTasaRequiresUxxiIdentity(): void
    {
        $this->expectException(InvalidTasaException::class);

        Tasa::imported('', 'A001', '2026-27', 'Matrícula', '20.00');
    }

    public function testSynchronizeComparesBothDescriptionsAndAmount(): void
    {
        $tasa = Tasa::imported(
            '10',
            'A001',
            '2026-27',
            'Matrícula',
            '20',
            'Tuition'
        );
        $now = new \DateTimeImmutable('2026-07-22 10:00:00');

        self::assertFalse($tasa->synchronize('Matrícula', '20.00', 'Tuition', $now));
        self::assertTrue($tasa->synchronize('Matrícula', '20.00', 'Updated tuition', $now));
        self::assertSame('Updated tuition', $tasa->getDescripcionIngles());
        self::assertSame($now, $tasa->getFechaImportacion());
    }

    /**
     * @return string[]
     */
    private function retiredPropertyNames(): array
    {
        return [
            'aceCodigo',
            'tipoTasaCodigo',
            'tipoImporteCodigo',
            'tipoCursoCodigo',
            'alojamientoTipo',
            'numSemanas',
        ];
    }
}
