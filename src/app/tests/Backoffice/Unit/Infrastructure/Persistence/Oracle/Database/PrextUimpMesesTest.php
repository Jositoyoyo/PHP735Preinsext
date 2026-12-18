<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUimp;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextUimpMesesTest extends TestCase
{
    public function testImportMonthLookupDoesNotFilterInactiveMonths(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return stripos($sql, 'vprext_meses') !== false && stripos($sql, 'activo') === false;
        }))->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([(object) ['mes' => '3'], (object) ['mes' => '12']]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextUimp();
        $database->setConnection($connection);
        self::assertCount(2, $database->findAllMeses());
    }
}
