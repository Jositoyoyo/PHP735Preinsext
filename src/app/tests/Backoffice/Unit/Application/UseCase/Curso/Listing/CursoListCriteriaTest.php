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
        self::assertSame([], $criteria->getErrors());
    }

    public function testEmptyValuesAndMissingSessionYear(): void
    {
        $criteria = CursoListCriteria::fromArray(['codigo' => ' ', 'semanas' => ''], null);
        self::assertSame('', $criteria->getAnyoAcademico());
        self::assertNull($criteria->getCodigo());
        self::assertNull($criteria->getSemanas());
        self::assertSame('', $criteria->getFilters()['codigo']);
        self::assertSame([], $criteria->getErrors());
    }

    /** @dataProvider invalidFilters */
    public function testInvalidFiltersKeepTheirErrors(array $filters, string $field, string $message): void
    {
        $criteria = CursoListCriteria::fromArray($filters, '2026-27');
        self::assertSame($message, $criteria->getErrors()[$field]);
        if (isset($filters[$field]) && is_string($filters[$field])) {
            self::assertSame(trim($filters[$field]), $criteria->get($field));
        }
    }

    public function invalidFilters(): array
    {
        return [
            [['semanas' => ['2']], 'semanas', 'backoffice.cursos.filters.invalid'],
            [['tipo_curso' => 'abc'], 'tipo_curso', 'backoffice.cursos.filters.invalid'],
            [['estado' => 'X'], 'estado', 'backoffice.cursos.filters.invalid'],
            [['fecha_inicio' => '2026-02-30'], 'fecha_inicio', 'backoffice.cursos.filters.invalid_date'],
            [['fecha_inicio' => '2026-07-01', 'fecha_fin' => '2026-06-30'], 'fecha_fin', 'backoffice.cursos.filters.invalid_range'],
        ];
    }
}
