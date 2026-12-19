<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoRepository;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class OraclePeriodoRepositoryTest extends TestCase
{
    public function testDatabasePassesArrayValuesToProcedures(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::exactly(2))->method('callProcedure')->willReturnCallback(static function (string $sql, array $params): array {
            $values = [];
            foreach ($params as $param) { $values[$param[0]] = $param[1]; }
            self::assertSame('Periodo', $values[':p_descperiodo']);
            self::assertSame('2026-01-01', $values[':p_datdesde']);
            self::assertSame('2026-12-31', $values[':p_dathasta']);
            self::assertSame('2026-27', $values[':p_any_anyaca']);
            if (strpos($sql, 'actualizar_periodo') !== false) { self::assertSame('7', $values[':p_codnum']); }
            return [':p_codnum' => '7'];
        });
        $query->method('prepare')->willReturnSelf();
        $query->method('bindParam')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObject')->willReturn((object) ['CODNUM' => '7']);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextPeriodos();
        $database->setConnection($connection);
        $data = ['codnum' => '7', 'descripcion' => 'Periodo', 'fecha_desde' => '2026-01-01', 'fecha_hasta' => '2026-12-31', 'anyo_academico' => '2026-27'];
        $database->create($data);
        $database->update($data);
    }
    public function testCreateAndUpdateMapEntitiesAndReturnPersistedData(): void
    {
        $database = $this->createMock(PrextPeriodos::class);
        $row = (object) ['CODNUM' => '7', 'DESCPERIODO' => 'Periodo', 'DATDESDE' => '2026-01-01', 'DATHASTA' => '2026-12-31', 'ANY_ANYACA' => '2026-27', 'FLGABIERTO' => 'S'];
        $expected = ['codnum' => null, 'descripcion' => 'Periodo', 'fecha_desde' => '2026-01-01', 'fecha_hasta' => '2026-12-31', 'anyo_academico' => '2026-27'];
        $database->expects(self::once())->method('create')->with($expected)->willReturn($row);
        $expected['codnum'] = '7';
        $database->expects(self::once())->method('update')->with($expected);
        $database->expects(self::once())->method('findById')->with('7')->willReturn($row);
        $repository = new OraclePeriodoRepository($database);
        $saved = $repository->create(Periodo::add('Periodo', '2026-01-01', '2026-12-31', '2026-27'));
        self::assertSame('7', $saved->getCodnum());
        self::assertTrue($saved->isAbierto());
        self::assertSame('7', $repository->update($saved)->getCodnum());
    }
    public function testTypeReferenceConflictIsMappedOnUpdate(): void
    {
        $database = $this->createMock(\Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos::class);
        $database->method('update')->willThrowException(new \RuntimeException('ORA-02292: UIMPADM.PREXT_TIPOSCURSO_FK1'));
        $this->expectException(\Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException::class);
        (new OraclePeriodoRepository($database))->update($this->periodo());
    }
    public function testConvertsMatchingOracleUniqueConstraintException(): void
    {
        $database = $this->createMock(PrextPeriodos::class);
        $database->method('create')->willThrowException(new \ErrorException('ORA-20107 ORA-00001: UIMPADM.PREXT_PERIODOS_UK1'));
        $repository = new OraclePeriodoRepository($database);
        $this->expectException(DuplicatePeriodoException::class);
        $repository->create(Periodo::add('Periodo', '2026-01-01', '2026-12-31', '2026-27'));
    }

    public function testDoesNotConvertOtherErrors(): void
    {
        $database = $this->createMock(PrextPeriodos::class);
        $database->method('update')->willThrowException(new \RuntimeException('ORA-00001: OTHER_CONSTRAINT'));
        $repository = new OraclePeriodoRepository($database);
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('OTHER_CONSTRAINT');
        $repository->update($this->periodo());
    }

    private function periodo(): Periodo
    {
        return new Periodo('1', 'Periodo', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026-27', false);
    }
}
