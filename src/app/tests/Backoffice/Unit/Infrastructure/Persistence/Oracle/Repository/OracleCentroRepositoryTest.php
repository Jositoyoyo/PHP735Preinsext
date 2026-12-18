<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCentros;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Centro\OracleCentroRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OracleCentroRepositoryTest extends TestCase
{
    public function testReadsAndMapsAllCenters(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return strpos($sql, 'vprext_centros') !== false && strpos(strtoupper($sql), 'WHERE') === false;
        }))->willReturnSelf();
        $query->expects(self::once())->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([
            (object) ['CODNUM' => '2', 'NOMID1' => ' Sede '],
            (object) ['codnum' => '3', 'nomid1' => null],
            (object) ['CODNUM' => null, 'NOMID1' => 'Sin codigo'],
        ]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCentros();
        $database->setConnection($connection);
        $centros = (new OracleCentroRepository($database))->findAll();

        self::assertCount(2, $centros);
        self::assertSame('2', $centros[0]->getCodnum());
        self::assertSame('Sede', $centros[0]->getNombre());
        self::assertSame('3', $centros[1]->getCodnum());
        self::assertNull($centros[1]->getNombre());
    }
}
