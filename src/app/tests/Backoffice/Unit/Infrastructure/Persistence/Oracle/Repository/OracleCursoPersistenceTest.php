<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoActivoConfigurationException;
use Backoffice\Domain\Repository\Curso\CursoSemanaInvalidaException;
use Backoffice\Domain\Repository\Curso\CursoTipoInvalidoException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso\OracleCursoRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OracleCursoPersistenceTest extends TestCase
{
    public function testProcedureReceivesIsoDatesAndCurrentUpdateArguments(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::exactly(2))->method('prepare')->with(self::stringContains('any_anyaca = :any_anyaca AND tipo_codalf = :tipo_codalf'))->willReturnSelf();
        $query->expects(self::exactly(4))->method('bindParam')->willReturnSelf();
        $query->expects(self::exactly(2))->method('execute')->with(true)->willReturnSelf();
        $query->expects(self::exactly(2))->method('fetchObjectAll')->willReturn([(object) ['CODNUM' => '42']]);
        $query->expects(self::exactly(2))->method('callProcedure')->willReturnCallback(
            function (string $sql, array $params): array {
                $values = [];
                foreach ($params as $param) {
                    $values[$param[0]] = $param[1];
                }
                self::assertSame('2026-06-15', $values[':p_fecha_inicio']);
                self::assertSame('2026-06-26', $values[':p_fecha_fin']);
                self::assertArrayNotHasKey(':p_desces', $values);
                self::assertArrayNotHasKey(':p_descen', $values);
                if (strpos($sql, 'crear_curso') !== false) {
                    self::assertSame('42', $values[':p_ticurso_cod']);
                    self::assertSame('48', $values[':p_tipo_codalf']);
                    self::assertSame(1, preg_match('/:p_ticurso_cod,\s*:p_codalf,\s*:p_nomes/', $sql));
                } else {
                    self::assertSame('42', $values[':p_ticurso_cod']);
                    self::assertSame(1, preg_match('/:p_codnum,\s*:p_ticurso_cod,\s*:p_codalf/', $sql));
                }
                return [];
            }
        );
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'centro' => '2',
            'any_anyaca' => '2026-27', 'tipo_codalf' => '48', 'fecha_inicio' => '15/06/26',
            'fecha_fin' => '2026-06-26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6', 'anio' => '2026'];
        $database->insert($data);
        $database->update('1', $data);
    }

    /** @dataProvider invalidTypeRows */
    public function testCreateRejectsMissingOrAmbiguousType(array $rows): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->method('prepare')->willReturnSelf();
        $query->method('bindParam')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn($rows);
        $query->expects(self::never())->method('callProcedure');
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        $this->expectException(CursoTipoInvalidoException::class);
        $database->insert(['any_anyaca' => '2026-27', 'tipo_codalf' => '48']);
    }

    public function invalidTypeRows(): array
    {
        return [[[]], [[(object) ['CODNUM' => '1'], (object) ['CODNUM' => '2']]]];
    }

    public function testMissingActiveStatusHasSpecificException(): void
    {
        $database = $this->createMock(PrextCursos::class);
        $database->method('insert')->willThrowException(new \RuntimeException('ORA-01400 PREXT_CURSOS ACTIVO'));
        $repository = new OracleCursoRepository($database);
        $curso = Curso::add('1', 'Nombre', 'Name', 'Descripcion', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '2', '6', '2026');
        $this->expectException(CursoActivoConfigurationException::class);
        $repository->insert($curso);
    }

    /** @dataProvider writeMethods */
    public function testWeekForeignKeyIsMappedForBothWrites(string $method): void
    {
        $database = $this->createMock(PrextCursos::class);
        $database->method($method)->willThrowException(new \RuntimeException('ORA-20104 (ORA-02291: UIMPADM.PREXT_CURSOS_FK3)'));
        $repository = new OracleCursoRepository($database);
        $curso = Curso::create('3', '1', 'Nombre', 'Name', 'Descripción', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '5', '6', '2026');
        $this->expectException(CursoSemanaInvalidaException::class);
        $repository->$method($curso);
    }

    public function testOtherForeignKeysAreNotMappedToWeeks(): void
    {
        $database = $this->createMock(PrextCursos::class);
        $database->method('insert')->willThrowException(new \RuntimeException('ORA-02291 UIMPADM.PREXT_CURSOS_FK30'));
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('FK30');
        (new OracleCursoRepository($database))->insert(Curso::add('1', 'Nombre', 'Name', 'Descripción', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '2', '6', '2026'));
    }

    public function writeMethods(): array { return [['insert'], ['update']]; }
}
