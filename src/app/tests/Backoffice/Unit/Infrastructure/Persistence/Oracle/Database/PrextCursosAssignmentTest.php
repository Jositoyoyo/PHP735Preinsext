<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextCursosAssignmentTest extends TestCase
{
    public function testFiltersActiveCoursesByApplicationYearAndType(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql): bool {
            return strpos($sql, 'c.any_anyaca = :any_anyaca') !== false
                && strpos($sql, 'c.tipocurso_codnum = :tipo_codnum') !== false
                && strpos($sql, "c.activo = 'S'") !== false;
        }))->willReturnSelf();
        $query->expects(self::exactly(2))->method('bindParam')->withConsecutive([':any_anyaca', '2026-27'], [':tipo_codnum', '7'])->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([(object) ['codnum' => '99']]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        self::assertCount(1, $database->findActiveByAnyoAndTipo('2026-27', '7'));
    }
}
