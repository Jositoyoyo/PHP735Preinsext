<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository\Recibo;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiRecibos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Recibo\OracleReciboMatriculaRepository;
use PHPUnit\Framework\TestCase;

class OracleReciboMatriculaRepositoryTest extends TestCase
{
    public function testMapsDatabaseRows(): void
    {
        $rows=[
            (object)['refreb'=>'A','datemi'=>'2026-08-01','impreb'=>'1','flginv'=>'N','datcob'=>null,'impcob'=>null,'autorizacion4b'=>null,'operacion4b'=>null],
            (object)['refreb'=>'Z','datemi'=>'2026-08-02','impreb'=>'2','flginv'=>'S','datcob'=>null,'impcob'=>null,'autorizacion4b'=>null,'operacion4b'=>null],
            (object)['refreb'=>'B','datemi'=>'2026-08-01','impreb'=>'3','flginv'=>'N','datcob'=>null,'impcob'=>null,'autorizacion4b'=>null,'operacion4b'=>null],
        ];
        $database=$this->createMock(PrextUxxiRecibos::class); $database->method('findByAcademicYearCourseAndDni')->willReturn($rows);
        $result=(new OracleReciboMatriculaRepository($database))->findByAcademicYearCourseAndDocument('2026','C','D');
        self::assertSame(['A','Z','B'],array_map(function($receipt){return $receipt->getReference();},$result));
    }

    public function testChecksIfAnyReceiptExists(): void
    {
        $database=$this->createMock(PrextUxxiRecibos::class);
        $database->expects(self::once())
            ->method('existsByAcademicYearCourseAndDni')
            ->with('2026','C','D')
            ->willReturn(true);

        self::assertTrue((new OracleReciboMatriculaRepository($database))->hasAnyByAcademicYearCourseAndDocument('2026','C','D'));
    }
}
