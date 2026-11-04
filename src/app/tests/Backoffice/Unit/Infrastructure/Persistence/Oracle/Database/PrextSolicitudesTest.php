<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextSolicitudesTest extends TestCase
{
    public function testAssignCursoUpdatesOnlyCourseFields(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(function (string $sql): bool {
            self::assertStringNotContainsString('curso_codnum', $sql);
            self::assertStringContainsString('curso_codalf = :curso_codalf', $sql);
            self::assertStringNotContainsString('nombre =', $sql);
            return true;
        }))->willReturnSelf();
        $query->expects(self::exactly(2))->method('bindParam')->willReturnSelf();
        $query->expects(self::once())->method('execute')->willReturnSelf();
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextSolicitudes();
        $database->setConnection($connection);

        $database->assignCurso('12', 'ABC');
    }
}
