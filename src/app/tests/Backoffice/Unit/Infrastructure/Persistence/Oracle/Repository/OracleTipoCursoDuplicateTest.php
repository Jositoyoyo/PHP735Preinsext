<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Domain\Repository\TipoCurso\InvalidTipoCursoReferenceException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleTipoCursoRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OracleTipoCursoDuplicateTest extends TestCase
{
    public function testDuplicateLookupUsesTypeAndYearParameters(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::stringContains('tipo_codalf = :tipo_codalf AND any_anyaca = :any_anyaca'))->willReturnSelf();
        $query->expects(self::exactly(2))->method('bindParam')->withConsecutive([':tipo_codalf', '51'], [':any_anyaca', '2026-27'])->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObject')->willReturn(null);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTipocurso();
        $database->setConnection($connection);
        self::assertNull($database->findByTipoAndAnyo('51', '2026-27'));
    }

    /** @dataProvider writeMethods */
    public function testUniqueConstraintIsMappedOnWrite(string $method): void
    {
        $database = $this->createMock(PrextTipocurso::class);
        $database->method($method)->willThrowException(new \ErrorException('ORA-20112: error (ORA-00001: UIMPADM.PREXT_TIPOSCURSO_UK1)'));
        $this->expectException(DuplicateTipoCursoException::class);
        (new OracleTipoCursoRepository($database))->$method($this->entity());
    }

    public function writeMethods(): array { return [['insert'], ['update']]; }

    /** @dataProvider writeMethods */
    public function testMissingReferenceIsMappedOnWrite(string $method): void
    {
        $database = $this->createMock(PrextTipocurso::class);
        $database->method($method)->willThrowException(new \ErrorException('ORA-20112 (ORA-02291: UIMPADM.PREXT_TIPOSCURSO_FK1)'));
        $this->expectException(InvalidTipoCursoReferenceException::class);
        (new OracleTipoCursoRepository($database))->$method($this->entity());
    }

    public function testCreateUsesPackageParameterOrderAndAcademicYear(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('callProcedure')->with(
            self::callback(static function (string $sql): bool {
                return preg_match('/:p_any_anyaca,\s*:p_nomes/', $sql) === 1 && strpos($sql, ':p_codalf') === false;
            }),
            self::callback(static function (array $params): bool {
                return in_array([':p_any_anyaca', '2026-27', 7], $params, true);
            }),
            [[':p_codnum', 50]]
        )->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTipocurso();
        $database->setConnection($connection);
        $database->insert([
            'codalf' => 'CUCE', 'any_anyaca' => '2026-27', 'nomes' => 'Curso',
            'nomen' => 'Course', 'desces' => 'Curso', 'descen' => 'Course',
            'activo' => 'S', 'tipo_codalf' => '51',
        ]);
    }

    public function testListFiltersByAcademicYearWithBoundParameter(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::stringContains('WHERE any_anyaca = :any_anyaca'))->willReturnSelf();
        $query->expects(self::once())->method('bindParam')->with(':any_anyaca', '2026-27')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTipocurso();
        $database->setConnection($connection);
        self::assertSame([], $database->findAll('2026-27'));
    }

    public function testUpdateUsesPackageSignatureWithoutCode(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('callProcedure')->with(
            self::callback(static function (string $sql): bool {
                return preg_match('/:p_codnum,\s*:p_nomes,\s*:p_nomen/', $sql) === 1 && strpos($sql, ':p_codalf') === false;
            }),
            self::callback(static function (array $params): bool {
                return in_array([':p_tipo_codalf', '51', 50], $params, true);
            })
        )->willReturn([]);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTipocurso();
        $database->setConnection($connection);
        $database->update('42', ['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Curso', 'descen' => 'Course', 'activo' => 'S', 'tipo_codalf' => '51']);
    }

    /** @dataProvider lookupQueries */
    public function testDuplicateLookupsUseBoundParameters(string $method, string $column, string $parameter): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(static function (string $sql) use ($column, $parameter): bool {
            return strpos($sql, 'WHERE ' . $column . ' = ' . $parameter) !== false;
        }))->willReturnSelf();
        $query->expects(self::once())->method('bindParam')->with($parameter, '48')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObject')->willReturn(null);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTipocurso();
        $database->setConnection($connection);
        self::assertNull($database->$method('48'));
    }

    public function lookupQueries(): array
    {
        return [
            ['findOneByTipoCodalf', 'tipo_codalf', ':tipo_codalf'],
        ];
    }

    public function testRethrowsOtherFailures(): void
    {
        $database = $this->createMock(PrextTipocurso::class);
        $database->method('update')->willThrowException(new \RuntimeException('ORA-00001 OTHER_CONSTRAINT'));
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('OTHER_CONSTRAINT');
        (new OracleTipoCursoRepository($database))->update($this->entity());
    }

    private function entity(): TipoCurso
    {
        return TipoCurso::create('1', 'Curso', 'Course', 'Descripcion', 'Description', 'N', '48');
    }
}
