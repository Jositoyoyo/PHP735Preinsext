<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasaFormChoices;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa\OracleTasaFormChoicesRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OracleTasaFormChoicesRepositoryTest extends TestCase
{
    /** @dataProvider queries */
    public function testSelectsDistinctValuesAndMapsRows(string $method, string $table, string $column): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql) use ($table): bool {
            return (strpos($sql, 'SELECT DISTINCT') !== false || strpos($sql, 'ROW_NUMBER()') !== false) && strpos($sql, $table) !== false;
        }))->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([(object) [$column => '6663'], (object) [strtolower($column) => '6663'], (object) [$column => null]]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTasaFormChoices();
        $database->setConnection($connection);
        self::assertSame($method === 'findCourseCodes' ? [6663 => '6663'] : ['6663'], (new OracleTasaFormChoicesRepository($database))->$method());
    }

    public function queries(): array
    {
        return [
            ['findCourseCodes', 'vprext_cursos', 'CODALF'],
            ['findAcademicYears', 'vprext_periodos', 'ANY_ANYACA'],
        ];
    }
}
