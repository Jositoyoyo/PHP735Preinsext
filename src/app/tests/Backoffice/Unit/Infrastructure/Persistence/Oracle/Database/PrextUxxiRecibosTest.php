<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiRecibos;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextUxxiRecibosTest extends TestCase
{
    public function testUsesThreeBoundParametersAndSelectsVerifiedValidity(): void
    {
        $query=$this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(self::callback(function(string $sql):bool{return strpos($sql,'rec.flginv')!==false&&strpos($sql,'ORDER BY rec.datemi DESC, rec.refreb DESC')!==false;}))->willReturnSelf();
        $query->expects(self::exactly(3))->method('bindParam')->willReturnSelf(); $query->method('execute')->with(true)->willReturnSelf(); $query->method('fetchObjectAll')->willReturn([]);
        $connection=$this->createMock(OracleConnectionInterface::class); $connection->method('createQuery')->willReturn($query);
        $database=new PrextUxxiRecibos(); $database->setConnection($connection);
        self::assertSame([],$database->findByAcademicYearCourseAndDni('2026','C1','DOC'));
    }
}
