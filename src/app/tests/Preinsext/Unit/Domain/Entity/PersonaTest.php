<?php

namespace Tests\Preinsext\Unit\Domain\Entity;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Persona;

class PersonaTest extends TestCase
{
    public function testCreateStoresPersonalData(): void
    {
        $persona = Persona::create(
            'NIF',
            '12345678Z',
            'Ana',
            'Lopez',
            'Garcia',
            'M',
            '2000-01-01',
            'ES',
            'ES',
            'Calle Mayor',
            '12',
            '28001',
            'Madrid',
            'ana@example.test',
            '910000000',
            '600000000'
        );

        self::assertNull($persona->getCodnum());
        self::assertSame('NIF', $persona->getTipodoc());
        self::assertSame('12345678Z', $persona->getNumdoc());
        self::assertSame('Ana', $persona->getNombre());
        self::assertSame('Lopez', $persona->getApellido1());
        self::assertSame('Garcia', $persona->getApellido2());
        self::assertSame('M', $persona->getSexo());
        self::assertSame('2000-01-01', $persona->getDatnato());
        self::assertSame('ES', $persona->getPaiNacional());
        self::assertSame('ES', $persona->getPaiDom());
        self::assertSame('Calle Mayor', $persona->getDomdom());
        self::assertSame('12', $persona->getNumdom());
        self::assertSame('28001', $persona->getCpdom());
        self::assertSame('Madrid', $persona->getPrvdom());
        self::assertSame('ana@example.test', $persona->getEmail());
        self::assertSame('910000000', $persona->getTelefono());
        self::assertSame('600000000', $persona->getMovil());
    }

    public function testCreateFromSolicitudStoresReferenceAndUsesApellidosAsFirstSurname(): void
    {
        $persona = Persona::createFromSolicitud(
            'PAS',
            'A1234567',
            'John',
            'Smith Jones',
            '1995-05-10',
            'GB',
            'ES',
            'Avenida Norte',
            'john@example.test',
            '910111222',
            '600111222',
            'REF001'
        );

        self::assertSame('PAS', $persona->getTipodoc());
        self::assertSame('A1234567', $persona->getNumdoc());
        self::assertSame('John', $persona->getNombre());
        self::assertSame('Smith Jones', $persona->getApellido1());
        self::assertNull($persona->getApellido2());
        self::assertSame('REF001', $persona->getReferencia());
        self::assertSame('John Smith Jones', $persona->getNombreCompleto());
    }

    public function testNuevaCreatesPersonaWithOnlyIdentityData(): void
    {
        $persona = Persona::nueva('NIE', 'X1234567L');

        self::assertSame('NIE', $persona->getTipodoc());
        self::assertSame('X1234567L', $persona->getNumdoc());
        self::assertNull($persona->getNombre());
        self::assertNull($persona->getReferencia());
    }

    public function testNameHelpersBuildFullNamesWithDocument(): void
    {
        $persona = $this->persona();

        self::assertSame('Lopez Garcia', $persona->getApellidos());
        self::assertSame('Lopez Garcia', $persona->getApellidosCompletos());
        self::assertSame('Ana Lopez Garcia', $persona->getNombreCompleto());
        self::assertSame('Ana Lopez Garcia (NIF: 12345678Z)', $persona->getNombreCompletoConDocumento());
    }

    public function testApellidosCompletosUsesOnlyFirstSurnameWhenSecondIsMissing(): void
    {
        $persona = Persona::create(
            'NIF',
            '12345678Z',
            'Ana',
            'Lopez',
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null
        );

        self::assertSame('Lopez', $persona->getApellidos());
        self::assertSame('Lopez', $persona->getApellidosCompletos());
    }

    public function testDireccionCompletaIncludesStreetNumberWhenPresent(): void
    {
        self::assertSame('Calle Mayor nº 12', $this->persona()->getDireccionCompleta());
    }

    public function testDireccionCompletaUsesOnlyStreetWhenNumberIsMissing(): void
    {
        $persona = Persona::create(
            'NIF',
            '12345678Z',
            'Ana',
            'Lopez',
            'Garcia',
            null,
            null,
            null,
            null,
            'Calle Mayor',
            null,
            null,
            null,
            null,
            null,
            null
        );

        self::assertSame('Calle Mayor', $persona->getDireccionCompleta());
    }

    private function persona(): Persona
    {
        return Persona::create(
            'NIF',
            '12345678Z',
            'Ana',
            'Lopez',
            'Garcia',
            'M',
            '2000-01-01',
            'ES',
            'ES',
            'Calle Mayor',
            '12',
            '28001',
            'Madrid',
            'ana@example.test',
            '910000000',
            '600000000'
        );
    }
}
