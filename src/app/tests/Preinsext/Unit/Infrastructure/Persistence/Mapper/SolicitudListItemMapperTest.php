<?php

namespace Tests\Preinsext\Unit\Infrastructure\Persistence\Mapper;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\ReadModel\SolicitudListReadModel;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudListReadModelMapper;

class SolicitudListItemMapperTest extends TestCase
{
    public function testMapsLegacySolicitudCursoRowToListItem(): void
    {
        $item = SolicitudListReadModelMapper::mapRowToEntity((object) [
            'codnum' => '2596',
            'falta' => '2026-07-14',
            'referencia' => '276934',
            'tipodoc' => 'DID',
            'numdoc' => 'B900000X23',
            'nombre' => 'Cristiano',
            'apellidos' => 'Ronaldo Nazario',
            'email' => 'jamartinezi@empresas.uimp.es',
            'any_anyaca' => '2026',
            'id_estado' => 'P',
            'codalf' => '653M',
            'nomid1' => 'CURSO QUINCENAL',
            'nom1' => 'Lengua y cultura espanola',
            'desc1' => 'Pendiente',
            'fecha_inicio' => '2026-07-04',
            'fecha_fin' => '2026-07-15',
            'numhor' => '100',
            'num_semanas' => '2',
            'tipo_curso_codalf' => ' 52 ',
        ]);

        self::assertInstanceOf(SolicitudListReadModel::class, $item);
        self::assertSame(2596, $item->getCodnum());
        self::assertSame('DID B900000X23', $item->getDocumento());
        self::assertSame('Cristiano Ronaldo Nazario', $item->getNombreCompleto());
        self::assertSame('CURSO QUINCENAL', $item->getCursoNombre());
        self::assertSame('Lengua y cultura espanola', $item->getTipoCursoNombre());
        self::assertSame('Pendiente', $item->getEstadoPreferencia());
        self::assertSame(100, $item->getNumeroHoras());
        self::assertSame(2, $item->getNumeroSemanas());
        self::assertSame('2026-07-04', $item->getFechaInicioCurso()->format('Y-m-d'));
        self::assertSame('52', $item->getTipoCursoCodalf());
    }

    public function testReturnsNullWhenRowIsNull(): void
    {
        self::assertNull(SolicitudListReadModelMapper::mapRowToEntity(null));
    }

    public function testMapsMissingCourseTypeAsNull(): void
    {
        $item = SolicitudListReadModelMapper::mapRowToEntity((object) ['codnum' => '1']);
        self::assertNull($item->getTipoCursoCodalf());
    }
}
