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
    /** @dataProvider writeMethods */
    public function testRepositoryForwardsTypeIdentifier(string $method): void
    {
        $database = $this->createMock(PrextCursos::class);
        $check = self::callback(static function (array $data): bool { return $data['tipocurso_codnum'] === '42' && $data['tipo_codalf'] === '51' && $data['desc1'] === 'Descripcion' && $data['desc3'] === 'Description'; });
        if ($method === 'insert') {
            $database->expects(self::once())->method('insert')->with($check);
        } else {
            $database->expects(self::once())->method('update')->with('3', $check);
        }
        $curso = Curso::create('3', '1', 'Nombre', 'Name', 'Descripcion', 'Description', '2', '2026-27', '51', '15/06/26', '26/06/26', '50', '2', '6', '2026', 'N', null, null, null, null, '42');
        (new OracleCursoRepository($database))->$method($curso);
    }
    public function testProcedureReceivesIsoDatesAndCurrentUpdateArguments(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::exactly(2))->method('callProcedure')->willReturnCallback(
            function (string $sql, array $params): array {
                $values = [];
                foreach ($params as $param) {
                    $values[$param[0]] = $param[1];
                }
                self::assertSame('2026-06-15', $values[':p_fecha_inicio']);
                self::assertSame('2026-06-26', $values[':p_fecha_fin']);
                self::assertSame('Descripcion', $values[':p_desc1']);
                self::assertSame('Description', $values[':p_desc3']);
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
        $data = ['tipocurso_codnum' => '42', 'codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'centro' => '2',
            'desc1' => 'Descripcion', 'desc3' => 'Description', 'any_anyaca' => '2026-27', 'tipo_codalf' => '48', 'fecha_inicio' => '15/06/26',
            'fecha_fin' => '2026-06-26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6', 'anio' => '2026'];
        $database->insert($data);
        $database->update('1', $data);
    }

    public function testProceduresReceiveBothDescriptions(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::exactly(2))->method('callProcedure')->willReturnCallback(
            static function (string $sql, array $params): array {
                $values = [];
                foreach ($params as $param) {
                    $values[$param[0]] = $param[1];
                }
                self::assertSame('Descripcion personalizada', $values[':p_desc1']);
                self::assertSame('Custom description', $values[':p_desc3']);
                self::assertSame(1, preg_match('/:p_anio,\s*(?::p_codnum,\s*)?:p_desc1,\s*:p_desc3/', $sql));
                return [];
            }
        );
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        $data = ['tipocurso_codnum' => '42', 'codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name',
            'desc1' => 'Descripcion personalizada', 'desc3' => 'Custom description', 'centro' => '2',
            'any_anyaca' => '2026-27', 'tipo_codalf' => '48', 'fecha_inicio' => '2026-06-15',
            'fecha_fin' => '2026-06-26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6', 'anio' => '2026'];
        $database->insert($data);
        $database->update('1', $data);
    }

    public function testInvalidCourseDateIsRejectedBeforeCallingOracle(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::never())->method('callProcedure');
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextCursos();
        $database->setConnection($connection);
        $data = ['tipocurso_codnum' => '42', 'codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name',
            'desc1' => 'Descripcion', 'desc3' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27',
            'tipo_codalf' => '48', 'fecha_inicio' => '31/02/26', 'fecha_fin' => '2026-06-26',
            'numhor' => '50', 'num_semanas' => '2', 'mes' => '6', 'anio' => '2026'];

        $this->expectException(\InvalidArgumentException::class);
        $database->insert($data);
    }

    /** @dataProvider writeMethods */
    public function testTypeForeignKeyIsMappedForBothWrites(string $method): void
    {
        $database = $this->createMock(PrextCursos::class);
        $database->method($method)->willThrowException(new \RuntimeException('ORA-02291 UIMPADM.PREXT_CURSOS_FK1'));
        $curso = Curso::create('3', '1', 'Nombre', 'Name', 'Descripcion', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '2', '6', '2026');
        $this->expectException(CursoTipoInvalidoException::class);
        (new OracleCursoRepository($database))->$method($curso);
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
