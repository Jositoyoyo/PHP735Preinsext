<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\ImportFromUxxi;

use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\UxxiTasaRowGrouper;
use PHPUnit\Framework\TestCase;

class UxxiTasaRowGrouperTest extends TestCase
{
    public function testSelectionIdentityUsesUxxiIdCourseAndAcademicYear(): void
    {
        $first = $this->row('10', 'A001', '2026-27', 'Matrícula', null, '20', '7', 'D', '550');
        $sameSelection = $this->row('10', 'A001', '2026-27', 'Matrícula', null, '20', '8', 'X', '999');
        $otherCourse = $this->row('10', 'B002', '2026-27');

        self::assertSame($first->getSelectionId(), $sameSelection->getSelectionId());
        self::assertNotSame($first->getSelectionId(), $otherCourse->getSelectionId());
        self::assertCount(2, UxxiTasaRowGrouper::group([$first, $sameSelection, $otherCourse]));
    }

    public function testIgnoresAuxiliaryDifferencesAndNormalizesSynchronizedData(): void
    {
        $first = $this->row('10', 'A001', '2026-27', ' Matrícula ', ' Tuition ', '20', '7', 'D', '550');
        $second = $this->row('10', 'A001', '2026-27', 'Matrícula', 'Tuition', '20.00', '8', 'X', '999');

        self::assertFalse(UxxiTasaRowGrouper::isAmbiguous([$first, $second]));
    }

    public function testDetectsDifferencesInEitherDescriptionOrAmount(): void
    {
        $base = $this->row('10');

        self::assertTrue(UxxiTasaRowGrouper::isAmbiguous([
            $base,
            $this->row('10', 'A001', '2026-27', 'Otra'),
        ]));
        self::assertTrue(UxxiTasaRowGrouper::isAmbiguous([
            $base,
            $this->row('10', 'A001', '2026-27', 'Matrícula', 'Other'),
        ]));
        self::assertTrue(UxxiTasaRowGrouper::isAmbiguous([
            $base,
            $this->row('10', 'A001', '2026-27', 'Matrícula', null, '21'),
        ]));
    }

    private function row(
        string $id,
        string $course = 'A001',
        string $year = '2026-27',
        string $description = 'Matrícula',
        ?string $englishDescription = null,
        string $amount = '20',
        string $ace = '7',
        string $amountType = 'D',
        string $feeType = '550'
    ): UxxiTasaRowReadModel {
        return new UxxiTasaRowReadModel(
            $id,
            $course,
            $description,
            $englishDescription,
            $amount,
            $ace,
            $amountType,
            $feeType,
            $year
        );
    }
}
