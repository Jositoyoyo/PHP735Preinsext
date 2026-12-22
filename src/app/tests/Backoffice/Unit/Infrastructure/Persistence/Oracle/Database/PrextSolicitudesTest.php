<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextSolicitudesTest extends TestCase
{
    /** @dataProvider courseIdentifiers */
    public function testAssignCursoUpdatesOnlyCourseFields(?string $course): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('callProcedure')->with(
            'BEGIN uimpadm.pkg_preinsext.actualizarsol_curso_codnum(:p_codnum, :p_curso_codnum); END;',
            [[':p_codnum', '12', 50], [':p_curso_codnum', $course, 50]]
        )->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextSolicitudes();
        $database->setConnection($connection);

        $database->assignCurso('12', $course);
    }

    public function courseIdentifiers(): array { return [['99'], [null]]; }
}
