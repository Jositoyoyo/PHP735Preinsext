<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository;

use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoRepository;
use PHPUnit\Framework\TestCase;

class OraclePeriodoRepositoryTest extends TestCase
{
    public function testTypeReferenceConflictIsMappedOnUpdate(): void
    {
        $database = $this->createMock(\Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos::class);
        $database->method('update')->willThrowException(new \RuntimeException('ORA-02292: UIMPADM.PREXT_TIPOSCURSO_FK1'));
        $this->expectException(\Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException::class);
        (new \Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoRepository($database))->update('1', 'Periodo', '2026-01-01', '2026-12-31', '2028-29');
    }
    public function testConvertsMatchingOracleUniqueConstraintException(): void
    {
        $database = $this->createMock(PrextPeriodos::class);
        $database->method('create')->willThrowException(new \ErrorException('ORA-20107 ORA-00001: UIMPADM.PREXT_PERIODOS_UK1'));
        $repository = new OraclePeriodoRepository($database);
        $this->expectException(DuplicatePeriodoException::class);
        $repository->create('Periodo', '2026-01-01', '2026-12-31', '2026-27');
    }

    public function testDoesNotConvertOtherErrors(): void
    {
        $database = $this->createMock(PrextPeriodos::class);
        $database->method('update')->willThrowException(new \RuntimeException('ORA-00001: OTHER_CONSTRAINT'));
        $repository = new OraclePeriodoRepository($database);
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('OTHER_CONSTRAINT');
        $repository->update('1', 'Periodo', '2026-01-01', '2026-12-31', '2026-27');
    }
}
