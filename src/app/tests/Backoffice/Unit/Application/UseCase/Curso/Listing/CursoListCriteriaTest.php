<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\Listing;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use PHPUnit\Framework\TestCase;

class CursoListCriteriaTest extends TestCase
{
    public function testFromArrayUsesSessionYearAndExplicitFilters(): void
    {
        $criteria = CursoListCriteria::fromArray([
            'any_anyaca' => '2020-21', 'codigo' => ' A01 ', 'nombre' => ' Nombre ',
            'tipo_curso' => '42', 'semanas' => '0', 'mes' => '6',
            'fecha_inicio' => '2026-06-01', 'fecha_fin' => '2026-06-30', 'estado' => 'S',
        ], '2026-27');
        self::assertSame('2026-27', $criteria->getAnyoAcademico());
        self::assertSame('A01', $criteria->getCodigo());
        self::assertSame('Nombre', $criteria->getNombre());
        self::assertSame('42', $criteria->getTipoCurso());
        self::assertSame('0', $criteria->getSemanas());
        self::assertSame('6', $criteria->getMes());
        self::assertSame('2026-06-01', $criteria->getFechaInicio());
        self::assertSame('2026-06-30', $criteria->getFechaFin());
        self::assertSame('S', $criteria->getEstado());
        self::assertSame('0', $criteria->getFilters()['semanas']);
        self::assertSame('0', $criteria->get('semanas'));
        self::assertSame('', $criteria->get('missing'));
    }

    public function testEmptyValuesAndMissingSessionYear(): void
    {
        $criteria = CursoListCriteria::fromArray(['codigo' => ' ', 'semanas' => ''], null);
        self::assertSame('', $criteria->getAnyoAcademico());
        self::assertNull($criteria->getCodigo());
        self::assertNull($criteria->getSemanas());
        self::assertSame('', $criteria->getFilters()['codigo']);
    }

    /** @dataProvider invalidFilters */
    public function testFiltersKeepStringsAndDiscardOtherValues(array $filters, string $field, string $expected): void
    {
        $criteria = CursoListCriteria::fromArray($filters, '2026-27');
        self::assertSame($expected, $criteria->get($field));
    }

    public function invalidFilters(): array
    {
        return [
            [['semanas' => ['2']], 'semanas', ''],
            [['tipo_curso' => ' abc '], 'tipo_curso', 'abc'],
            [['estado' => 'X'], 'estado', 'X'],
            [['fecha_inicio' => '2026-02-30'], 'fecha_inicio', '2026-02-30'],
        ];
    }
}
