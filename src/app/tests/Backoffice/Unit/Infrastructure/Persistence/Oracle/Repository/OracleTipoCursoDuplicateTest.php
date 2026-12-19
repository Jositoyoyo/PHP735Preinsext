<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleTipoCursoRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OracleTipoCursoDuplicateTest extends TestCase
{
    public function testCreateUsesPackageParameterOrderAndAcademicYear(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('callProcedure')->with(
            self::callback(static function (string $sql): bool {
                return preg_match('/:p_codalf,\s*:p_any_anyaca,\s*:p_nomes/', $sql) === 1;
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
            ['findOneByCodalf', 'codalf', ':codalf'],
            ['findOneByTipoCodalf', 'tipo_codalf', ':tipo_codalf'],
        ];
    }

    /** @dataProvider constraints */
    public function testMapsExpectedOracleConstraint(string $constraint, string $field): void
    {
        $database = $this->createMock(PrextTipocurso::class);
        $database->method('insert')->willThrowException(new \ErrorException('ORA-20112 ORA-00001: ' . $constraint));
        try {
            (new OracleTipoCursoRepository($database))->insert($this->entity());
            self::fail('Expected duplicate exception');
        } catch (DuplicateTipoCursoException $exception) {
            self::assertSame($field, $exception->getField());
        }
    }

    public function testRethrowsOtherFailures(): void
    {
        $database = $this->createMock(PrextTipocurso::class);
        $database->method('update')->willThrowException(new \RuntimeException('ORA-00001 OTHER_CONSTRAINT'));
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('OTHER_CONSTRAINT');
        (new OracleTipoCursoRepository($database))->update($this->entity());
    }

    public function constraints(): array
    {
        return ['unique' => ['PREXT_TIPOSCURSO_UK1', 'codalf']];
    }

    private function entity(): TipoCurso
    {
        return TipoCurso::create('1', 'AU', 'Curso', 'Course', 'Descripcion', 'Description', 'N', '48');
    }
}
