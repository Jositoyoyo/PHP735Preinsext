<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiPlanes;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextUxxiPlanesSearchTest extends TestCase
{
    /** @dataProvider filters */
    public function testQueryBindsYearAndOptionalCode(?string $code): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql) use ($code): bool {
            return strpos($sql, 'any_anyaca = :any_anyaca') !== false
                && (strpos($sql, 'codalf = :codalf') !== false) === ($code !== null)
                && strpos($sql, ':fecha_desde') === false;
        }))->willReturnSelf();
        $query->expects(self::exactly($code === null ? 1 : 2))->method('bindParam')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextUxxiPlanes();
        $database->setConnection($connection);
        self::assertSame([], $database->findByYearAndCode('2026-27', $code));
    }

    public function filters(): array
    {
        return ['all' => [null], 'code' => ['6662']];
    }
}
