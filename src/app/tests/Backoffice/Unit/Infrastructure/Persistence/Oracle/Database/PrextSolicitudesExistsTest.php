<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextSolicitudesExistsTest extends TestCase
{
    /** @dataProvider rows */
    public function testChecksAllApplicationsForCourse(?object $row, bool $expected): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(
            'SELECT 1 FROM uimpadm.vprext_solicitudes WHERE curso_codnum = :curso_codnum AND ROWNUM = 1'
        )->willReturnSelf();
        $query->expects(self::once())->method('bindParam')->with(':curso_codnum', '4')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObject')->willReturn($row);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextSolicitudes();
        $database->setConnection($connection);

        self::assertSame($expected, $database->existsByCursoCodnum('4'));
    }

    public function rows(): array
    {
        return [[(object) ['1' => '1'], true], [null, false]];
    }
}
