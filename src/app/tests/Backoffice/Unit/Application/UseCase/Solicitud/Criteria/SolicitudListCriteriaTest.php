<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\Criteria;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use PHPUnit\Framework\TestCase;

class SolicitudListCriteriaTest extends TestCase
{
    public function testFromArrayKeepsCursoCodnum(): void
    {
        $filter = SolicitudListCriteria::fromArray([
            'any_anyaca' => '2026',
            'curso_codnum' => '123',
        ], '2026');

        self::assertSame('123', $filter->getCursoCodnum());
        self::assertTrue($filter->hasActiveFilters());
    }

    public function testEmptyCursoCodnumIsNormalizedToNull(): void
    {
        $filter = SolicitudListCriteria::fromArray([
            'curso_codnum' => ' ',
        ], '2026');

        self::assertNull($filter->getCursoCodnum());
    }
}
