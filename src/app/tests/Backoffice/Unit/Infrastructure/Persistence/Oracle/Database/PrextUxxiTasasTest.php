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

    public function testPaginationGroupsBeforeLimitingAndSortsByNumericAmount(): void
    {
        $sqls = [];
        $bindings = [];
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::exactly(2))->method('prepare')->willReturnCallback(static function ($sql) use (&$sqls, $query) { $sqls[] = $sql; return $query; });
        $query->method('bindParam')->willReturnCallback(static function ($key, $value) use (&$bindings, $query) { $bindings[$key] = $value; return $query; });
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObject')->willReturn((object) ['TOTAL' => '251']);
        $query->method('fetchObjectAll')->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextUxxiTasas();
        $database->setConnection($connection);
        $result = $database->findPage('2026-27', 'A001', 2, 100, 'importe', 'DESC');
        self::assertSame(251, $result['total']);
        self::assertStringContainsString('GROUP BY', $sqls[0]);
        self::assertStringContainsString('MIN(tas.impeco)', $sqls[1]);
        self::assertStringContainsString('amount DESC', $sqls[1]);
        self::assertStringContainsString('JOIN uimpadm.vprext_uxxi_tasas', $sqls[1]);
        self::assertSame('100', $bindings[':offset_rows']);
        self::assertSame('200', $bindings[':end_rows']);
    }

    public function testRejectsUntrustedSortBeforeQuery(): void
    {
        $database = new PrextUxxiTasas();
        $this->expectException(\InvalidArgumentException::class);
        $database->findPage('2026-27', '', 1, 100, 'importe; DROP TABLE x', 'ASC');
    }
}
