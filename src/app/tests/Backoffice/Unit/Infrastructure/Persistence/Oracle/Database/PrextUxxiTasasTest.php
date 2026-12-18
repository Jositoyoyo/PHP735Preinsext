<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiTasas;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextUxxiTasasTest extends TestCase
{
    /** @dataProvider courseFilters */
    public function testQueryUsesOptionalCourseFilter(string $course, bool $hasFilter): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function ($sql) use ($hasFilter): bool {
            return strpos($sql, 'tas.any_anyaca = :anyo_academico') !== false
                && (strpos($sql, 'tas.pla_codalf = :curso_codigo') !== false) === $hasFilter;
        }))->willReturnSelf();
        $query->expects(self::exactly($hasFilter ? 2 : 1))->method('bindParam')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextUxxiTasas();
        $database->setConnection($connection);
        self::assertSame([], $database->findByAcademicYearAndCourse('2026-27', $course));
    }

    public function courseFilters(): array { return [['', false], ['A001', true]]; }
}
