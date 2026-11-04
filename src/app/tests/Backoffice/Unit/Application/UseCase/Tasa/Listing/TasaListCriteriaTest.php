<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\Listing;

use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use PHPUnit\Framework\TestCase;

class TasaListCriteriaTest extends TestCase
{
    public function testNormalizesUnsafePaginationAndSort(): void
    {
        $criteria = new TasaListCriteria(
            null,
            null,
            null,
            null,
            -1,
            999,
            'DROP TABLE',
            'SIDEWAYS'
        );
        self::assertSame(1,$criteria->getPage()); self::assertSame(25,$criteria->getLimit()); self::assertSame('id',$criteria->getSort()); self::assertSame('DESC',$criteria->getDirection());
    }
}
