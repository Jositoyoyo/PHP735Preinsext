<?php

namespace Tests\Preinsext\Unit\Infrastructure\Persistence\Mapper;

use PHPUnit\Framework\TestCase;
use Preinsext\Infrastructure\Persistence\Mapper\CursoReadModelMapper;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudMapper;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudReadModelMapper;
use Preinsext\Infrastructure\Persistence\Mapper\TipoCursoReadModelMapper;

class RemainingPreinsextMappersTest extends TestCase
{
    public function testCourseAndTypeCourseMappersHandleNullRowsListsAndNullableNumbers(): void
    {
        self::assertNull(CursoReadModelMapper::mapRowToEntity(null));
        self::assertNull(TipoCursoReadModelMapper::mapRowToEntity(null));

        $curso = CursoReadModelMapper::mapRowToEntity((object) [
            'codnum' => 'C1', 'codalf' => ' ALF1 ', 'nombre' => 'Intensivo',
            'descripcion' => 'Curso intensivo', 'centro' => 'Madrid', 'any_anyaca' => '2026',
            'tipo_codalf' => '51', 'fecha_inicio' => '2026-07-01', 'fecha_fin' => '2026-07-15',
            'numhor' => '80', 'num_semanas' => '2', 'mes' => '7', 'anio' => '2026', 'semana' => '27',
        ]);
        self::assertSame('C1', $curso->getCodnum());
        self::assertSame(' ALF1 ', $curso->getCodalf());
        self::assertSame(2, $curso->getNumSemanas());
        self::assertSame(7, $curso->getMes());
        self::assertSame(2026, $curso->getAnio());
        self::assertCount(2, CursoReadModelMapper::mapRowsToEntity([(object) ['codnum' => 'C2'], (object) ['codnum' => 'C3']]));
        self::assertSame(0, CursoReadModelMapper::mapRowToEntity((object) ['num_semanas' => 'no-number'])->getNumSemanas());

        $tipo = TipoCursoReadModelMapper::mapRowToEntity((object) [
            'codnum' => 'T1', 'any_anyaca' => '2026-27', 'nombre' => 'CEFE', 'descripcion' => 'General',
            'activo' => 'S', 'tipo_codalf' => '51',
        ]);
        self::assertSame('T1', $tipo->getCodnum());
        self::assertSame('2026-27', $tipo->getAnyAnyaca());
        self::assertSame('CEFE', $tipo->getNombre());
        self::assertSame('General', $tipo->getDescripcion());
        self::assertSame('51', $tipo->getTipoCodalf());
        self::assertTrue($tipo->isActivo());
        self::assertFalse(TipoCursoReadModelMapper::mapRowToEntity((object) ['activo' => 'N'])->isActivo());
        self::assertCount(1, TipoCursoReadModelMapper::mapRowsToEntity([(object) ['codnum' => 'T2']]));
    }

    public function testSolicitudMapperMapsRowsAndLeavesMissingOptionalDatesNull(): void
    {
        self::assertNull(SolicitudMapper::mapRowToEntity(null));
        $solicitud = SolicitudMapper::mapRowToEntity((object) [
            'codnum' => '10', 'falta' => '01/07/26', 'fmodif' => null, 'referencia' => 'REF1',
            'tipodoc' => 'NIF', 'numdoc' => '12345678Z', 'nombre' => 'Ana',
            'datnacto' => '01/01/00', 'otra_fecha' => 'S', 'otra_fini' => '01/07/30',
        ]);

        self::assertSame('10', $solicitud->getCodnum());
        self::assertSame('REF1', $solicitud->getReferencia());
        self::assertSame('Ana', $solicitud->getNombre());
        self::assertSame('01/07/2026', $solicitud->getFalta()->format('d/m/Y'));
        self::assertNull($solicitud->getFmodif());
        self::assertSame('01/01/2000', $solicitud->getDatnacto()->format('d/m/Y'));
        self::assertSame('S', $solicitud->getOtraFecha());
        self::assertCount(2, SolicitudMapper::mapRowsToEntity([(object) ['codnum' => '1'], (object) ['codnum' => '2']]));
    }

    public function testSolicitudReadModelMapperSupportsLegacyFallbacksAndEmptyRows(): void
    {
        self::assertNull(SolicitudReadModelMapper::mapRowToEntity(null));
        $model = SolicitudReadModelMapper::mapRowToEntity((object) [
            'codnum' => '12', 'falta' => '2026-07-01', 'referencia' => ' REF12 ',
            'tipodoc' => 'NIF', 'desid1' => 'Documento nacional', 'numdoc' => ' 12345678Z ',
            'nombre' => ' Ana ', 'apellidos' => ' López ', 'sexo' => 'M', 'datnacto' => '2000-01-01',
            'num_semanas' => '3', 'curso_fecha_inicio' => '2026-07-01',
        ]);

        self::assertSame(12, $model->getCodnum());
        self::assertSame('REF12', $model->getReferencia());
        self::assertSame('NIF', $model->getTipoDocumentoCodigo());
        self::assertSame('Documento nacional', $model->getTipoDocumentoNombreEs());
        self::assertSame('12345678Z', $model->getNumeroDocumento());
        self::assertSame('Ana', $model->getNombre());
        self::assertSame('2026-07-01', $model->getFechaAlta()->format('Y-m-d'));
        self::assertSame(3, $model->getCursoNumSemanas());

        $empty = SolicitudReadModelMapper::mapRowToEntity((object) []);
        self::assertSame(0, $empty->getCodnum());
        self::assertNull($empty->getReferencia());
        self::assertNull(SolicitudReadModelMapper::mapRowToEntity(null));
    }
}
