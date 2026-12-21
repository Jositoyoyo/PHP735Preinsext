<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\Listing;

use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Backoffice\Application\UseCase\Tasa\Listing\ListTasasUseCase;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaListRepositoryInterface;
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

    public function testAmountBoundsPreserveZeroAndNormalizeDecimalSeparators(): void
    {
        $criteria = TasaListCriteria::fromArray(['importe_min' => '0,00', 'importe_max' => '12.3'], '2026-27');
        self::assertSame('0', $criteria->getImporteMinCents());
        self::assertSame('1230', $criteria->getImporteMaxCents());
        self::assertSame([], $criteria->getErrors());
    }

    /** @dataProvider invalidRanges */
    public function testRejectsInvalidAmountsAndRanges(array $data): void
    {
        self::assertNotEmpty(TasaListCriteria::fromArray($data, '2026-27')->getErrors());
    }

    public function invalidRanges(): array
    {
        return [
            [['importe_min' => '-1']], [['importe_max' => '1.234']], [['importe_min' => ['1']]],
            [['importe_min' => '12,01', 'importe_max' => '12.00']],
            [['importe_min' => '9999999999.99', 'importe_max' => '9999999999.98']],
        ];
    }

    public function testUnpagedListDoesNotQueryWithoutYearOrWithInvalidRange(): void
    {
        $repository = $this->createMock(TasaListRepositoryInterface::class);
        $repository->expects(self::never())->method('findAllByCriteria');
        $useCase = new ListTasasUseCase($repository);
        self::assertSame([], $useCase->executeAll(TasaListCriteria::fromArray([]))->getData()->getItems());
        self::assertSame([], $useCase->executeAll(TasaListCriteria::fromArray(['importe_min' => '-1'], '2026-27'))->getData()->getItems());
    }
}
