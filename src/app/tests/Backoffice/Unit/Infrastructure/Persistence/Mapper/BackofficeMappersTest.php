<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Mapper;

use Backoffice\Application\ReadModel\Administrador\AdministradorDetailReadModel;
use Backoffice\Application\ReadModel\Administrador\AdministradorListItemReadModel;
use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Backoffice\Application\ReadModel\Curso\CursoListItemReadModel;
use Backoffice\Application\ReadModel\Periodo\PeriodoDetailReadModel;
use Backoffice\Application\ReadModel\Periodo\PeriodoListItemReadModel;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDocumentoItemReadModel;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\ReadModel\Solicitud\SolicitudHistorialItemReadModel;
use Backoffice\Application\ReadModel\Solicitud\SolicitudListItemReadModel;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoListItemReadModel;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Entity\Solicitud\SolicitudPreferencias;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Infrastructure\Persistence\Mapper\Administrador\AdministradorDetailMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Administrador\AdministradorListItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Administrador\AdministradorMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Curso\CursoDetailMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Curso\CursoListItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Curso\CursoMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Periodo\PeriodoDetailMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Periodo\PeriodoListItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Periodo\PeriodoMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudDetailMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudListItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\SolicitudDocumentacion\SolicitudDocumentacionMapper;
use Backoffice\Infrastructure\Persistence\Mapper\SolicitudHistorial\SolicitudHistorialItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\SolicitudPreferencias\SolicitudPreferenciasMapper;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoDetailMapper;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoListItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoMapper;
use PHPUnit\Framework\TestCase;

class BackofficeMappersTest extends TestCase
{
    public function testTipoCursoMappersMapDomainAndReadModels(): void
    {
        $row = (object) [
            'CODNUM' => '10',
            'NOMES' => 'Curso ES',
            'NOMEN' => 'Course EN',
            'DESCES' => 'Descripcion ES',
            'DESCEN' => 'Description EN',
            'ACTIVO' => 'S',
            'TIPO_CODALF' => '51',
        ];

        $entity = TipoCursoMapper::mapRowToEntity($row);
        $item = TipoCursoListItemMapper::mapRow($row);
        $detail = TipoCursoDetailMapper::mapRow($row);

        self::assertInstanceOf(TipoCurso::class, $entity);
        self::assertInstanceOf(TipoCursoListItemReadModel::class, $item);
        self::assertInstanceOf(TipoCursoDetailReadModel::class, $detail);
        self::assertSame('51', $entity->getTipoCodalf());
        self::assertSame('10', $item->getCodnum());
        self::assertSame('51', $detail->getTipoCodalf());
    }

    public function testPeriodoMappersMapDomainAndReadModels(): void
    {
        $row = (object) [
            'codnum' => '7',
            'descperiodo' => ' Abierto ',
            'datdesde' => '01/01/26',
            'dathasta' => '31/12/26',
            'any_anyaca' => ' 2026 ',
            'flgabierto' => 'S',
        ];

        $entity = PeriodoMapper::mapRowToEntity($row);
        $item = PeriodoListItemMapper::mapRow($row);
        $detail = PeriodoDetailMapper::mapRow($row);

        self::assertInstanceOf(Periodo::class, $entity);
        self::assertInstanceOf(PeriodoListItemReadModel::class, $item);
        self::assertInstanceOf(PeriodoDetailReadModel::class, $detail);
        self::assertSame('Abierto', $entity->getDescripcion());
        self::assertTrue($item->isAbierto());
        self::assertSame('31/12/2026', $detail->getFechaHasta()->format('d/m/Y'));
    }

    public function testAdministradorMappersMapDomainAndReadModels(): void
    {
        $row = (object) [
            'ID' => '8',
            'NOMBRE' => 'Admin',
            'EMAIL' => 'admin@uimp.es',
            'PASSWORD' => 'main-hash',
            'F_ALTA' => '15/06/2026',
            'FLG_SUPERUSR' => 'N',
            'FLG_ACTIVO' => 'S',
            'TEMPORARY_PASSWORD' => 'temporary-hash',
            'TEMPORARY_PASSWORD_EXPIRES_AT' => '16/06/2026',
            'FLG_MUST_CHANGE_PASSWORD' => 'S',
            'PASSWORD_UPDATED_AT' => '17/06/2026',
        ];

        $entity = AdministradorMapper::mapRowToEntity($row);
        $detail = AdministradorDetailMapper::mapRow($row);
        $items = AdministradorListItemMapper::mapRows([$row]);

        self::assertInstanceOf(Administrador::class, $entity);
        self::assertInstanceOf(AdministradorDetailReadModel::class, $detail);
        self::assertCount(1, $items);
        self::assertInstanceOf(AdministradorListItemReadModel::class, $items[0]);
        self::assertSame('temporary-hash', $entity->getTemporaryPasswordHash());
        self::assertTrue($entity->mustChangePassword());
        self::assertSame('Admin', $detail->getNombre());
        self::assertTrue($items[0]->isActive());
    }

    public function testCursoMappersMapDomainAndReadModels(): void
    {
        $row = (object) [
            'CODNUM' => '20',
            'CODALF' => 'ESP',
            'NOMES' => 'Curso ES',
            'NOMEN' => 'Course EN',
            'DESCES' => 'Descripcion ES',
            'DESCEN' => 'Description EN',
            'CENTRO' => 'Santander',
            'ANY_ANYACA' => '2026',
            'TIPO_CODALF' => '51',
            'FECHA_INICIO' => '01/07/2026',
            'FECHA_FIN' => '15/07/2026',
            'NUMHOR' => '40',
            'NUM_SEMANAS' => '2',
            'MES' => '7',
            'ANIO' => '2026',
            'ACTIVO' => 'S',
        ];

        $entity = CursoMapper::mapRowToEntity($row);
        $item = CursoListItemMapper::mapRow($row);
        $detail = CursoDetailMapper::mapRow($row);

        self::assertInstanceOf(Curso::class, $entity);
        self::assertInstanceOf(CursoListItemReadModel::class, $item);
        self::assertInstanceOf(CursoDetailReadModel::class, $detail);
        self::assertSame('Descripcion ES', $entity->getDesces());
        self::assertSame('2', $item->getNumSemanas());
        self::assertTrue($detail->isActivo());
    }

    public function testCursoMappersReadDatabaseDescriptionColumns(): void
    {
        $row = (object) ['DESC1' => 'Texto español', 'DESC3' => 'English text'];
        foreach ([CursoMapper::mapRowToEntity($row), CursoDetailMapper::mapRow($row)] as $curso) {
            self::assertSame('Texto español', $curso->getDesces());
            self::assertSame('English text', $curso->getDescen());
        }
    }

    public function testCursoDetailMapperReadsInternalTypeIdentifier(): void
    {
        $item = CursoDetailMapper::mapRow((object) ['TIPO_CODALF' => '51', 'TIPOCURSO_CODNUM' => '42']);
        self::assertSame('51', $item->getTipoCodalf());
        self::assertSame('42', $item->getTipoCursoCodnum());
    }

    public function testCursoListMapperReadsLabelsAndIsoDates(): void
    {
        $row = (object) [
            'SEMANA_DESCES' => 'Semanal', 'SEMANA_DESCEN' => 'One week',
            'MES_DESCES' => 'Junio', 'MES_DESCEN' => 'June',
            'FECHA_INICIO_ISO' => '2026-06-15', 'FECHA_FIN_ISO' => '2026-06-19',
        ];
        $item = CursoListItemMapper::mapRow($row);
        self::assertSame('Semanal', $item->getSemanaDesces());
        self::assertSame('One week', $item->getSemanaDescen());
        self::assertSame('Junio', $item->getMesDesces());
        self::assertSame('June', $item->getMesDescen());
        self::assertSame('2026-06-15', $item->getFechaInicioIso());
        self::assertSame('2026-06-19', $item->getFechaFinIso());
    }

    public function testSolicitudListItemMapperMapsCurrentProjection(): void
    {
        $item = SolicitudListItemMapper::mapRowToEntity((object) [
            'SOLICITUD_CODNUM' => '30',
            'SOLICITUD_FECHA_ALTA' => '01/07/2026',
            'SOLICITUD_FECHA_MODIFICACION' => '02/07/2026',
            'SOLICITUD_REFERENCIA' => ' REF-30 ',
            'TIPO_DOCUMENTO_CODIGO' => 'PAS',
            'NUMERO_DOCUMENTO' => ' A123 ',
            'NOMBRE' => 'Ana',
            'APELLIDOS' => 'Perez',
            'EMAIL' => 'ana@example.test',
            'ANYO_ACADEMICO' => '2026',
            'PRE_TELEFONO' => '+34', 'TELEFONO' => '910', 'PRE_MOVIL' => '+33', 'MOVIL' => '600',
            'ESTADO_PREFERENCIA_ID' => 'PEN',
            'PREFERENCIAS_OBSERVACIONES' => 'Observaciones', 'PREFERENCIAS_MOTIVOS_DENEGACION' => 'Motivos',
            'CURSO_CODNUM' => '20',
            'CURSO_CODALF' => 'CUR20',
            'CURSO_NOMBRE_ES' => 'Curso espanol',
            'CURSO_NOMBRE_EN' => 'Course', 'CURSO_CENTRO' => '2',
            'CURSO_FECHA_INICIO' => '03/07/2026', 'CURSO_FECHA_FIN' => '04/07/2026',
            'TIPO_CURSO_CODNUM' => '51', 'TIPO_CURSO_NOMBRE_ES' => 'Tipo', 'TIPO_CURSO_NOMBRE_EN' => 'Type',
            'ESTADO_NOMBRE_EN' => 'Pending', 'OTRA_FECHA_INICIO' => '05/07/2026', 'OTRA_FECHA_FIN' => '06/07/2026',
            'NUMERO_HORAS' => '60', 'MES' => '7', 'ANIO' => '2026',
            'NUMERO_SEMANAS' => '2',
            'ESTADO_NOMBRE_ES' => 'Pendiente',
        ]);

        self::assertInstanceOf(SolicitudListItemReadModel::class, $item);
        self::assertSame('30', $item->getCodnum());
        self::assertSame('REF-30', $item->getReferencia());
        self::assertSame('PAS A123', $item->getDocumento());
        self::assertSame('Ana Perez', $item->getNombreCompleto());
        self::assertSame('CUR20', $item->getCursoCodalf());
        self::assertSame(2, $item->getNumeroSemanas());
        self::assertSame('Pendiente', $item->getEstadoPreferencia());
        self::assertSame('2026-07-01', $item->getFechaAlta()->format('Y-m-d'));
        self::assertSame('2026-07-02', $item->getFechaModificacion()->format('Y-m-d'));
        self::assertSame('ana@example.test', $item->getEmail());
        self::assertSame('2026', $item->getAnyoAcademico());
        self::assertSame(['+34', '910', '+33', '600'], [$item->getPreTelefono(), $item->getTelefono(), $item->getPreMovil(), $item->getMovil()]);
        self::assertSame(['PEN', 'Observaciones', 'Motivos'], [$item->getEstadoPreferenciaId(), $item->getPreferenciasObservaciones(), $item->getPreferenciasMotivosDenegacion()]);
        self::assertSame(['20', 'Curso espanol', 'Course', '2'], [$item->getCursoCodnum(), $item->getCursoNombreEs(), $item->getCursoNombreEn(), $item->getCursoCentro()]);
        self::assertSame('2026-07-03', $item->getFechaInicioCurso()->format('Y-m-d'));
        self::assertSame('2026-07-04', $item->getFechaFinCurso()->format('Y-m-d'));
        self::assertSame(['51', 'Tipo', 'Type', 'Pendiente', 'Pending'], [$item->getTipoCursoCodnum(), $item->getTipoCursoNombreEs(), $item->getTipoCursoNombreEn(), $item->getEstadoNombreEs(), $item->getEstadoNombreEn()]);
        self::assertSame('2026-07-05', $item->getOtraFechaInicio()->format('Y-m-d'));
        self::assertSame('2026-07-06', $item->getOtraFechaFin()->format('Y-m-d'));
        self::assertSame([60, '7', '2026'], [$item->getNumeroHoras(), $item->getMes(), $item->getAnio()]);
        $empty = SolicitudListItemMapper::mapRowToEntity((object) []);
        self::assertNull($empty->getNumeroSemanas());
        self::assertNull($empty->getOtraFechaInicio());
    }

    public function testSolicitudDetailMapperMapsCurrentAndLegacyAliases(): void
    {
        $detail = SolicitudDetailMapper::mapRowToEntity((object) [
            'CODNUM' => '2530',
            'REFERENCIA' => ' REF-2530 ',
            'TIPODOC' => 'PAS',
            'DESID1' => 'Pasaporte',
            'NUMDOC' => ' A123 ',
            'NOMBRE' => 'Ana',
            'APELLIDOS' => 'Perez',
            'CODALF' => 'CUR20',
            'NOMID1' => 'Curso espanol',
            'ID_ESTADO' => 'ADM',
            'DESC1' => 'Admitida',
            'OBSERVACIONES' => 'Ok',
        ]);

        self::assertInstanceOf(SolicitudDetailReadModel::class, $detail);
        self::assertSame('2530', $detail->getCodnum());
        self::assertSame('Pasaporte A123', $detail->getDocumento());
        self::assertSame('Ana Perez', $detail->getNombreCompleto());
        self::assertSame('CUR20 - Curso espanol', $detail->getCursoDescripcion());
        self::assertSame('ADM', $detail->getIdEstado());
        self::assertSame('Admitida', $detail->getEstado());
        self::assertSame('Ok', $detail->getObservaciones());
    }

    public function testSolicitudDocumentacionMapperMapsDocumentProjection(): void
    {
        $documento = SolicitudDocumentacionMapper::mapRowToEntity((object) [
            'FALTA' => '01/07/2026',
            'SOL_CODNUM' => '2530',
            'FILE_NAME' => 'pasaporte.pdf',
            'FILE_TYPE' => 'application/pdf',
            'FULL_PATH' => '/upload/pasaporte.pdf',
            'DOC_CODNUM' => '7',
            'TIPOES' => 'Documento',
            'DESCES' => 'Pasaporte',
            'FLGOBLIGA' => 'S',
            'FLGACTIVO' => 'S',
        ]);

        self::assertInstanceOf(SolicitudDocumentoItemReadModel::class, $documento);
        self::assertSame('2530', $documento->getSolCodnum());
        self::assertSame('Documento', $documento->getTipo());
        self::assertSame('Pasaporte', $documento->getDescripcion());
        self::assertTrue($documento->isUploaded());
        self::assertTrue($documento->isRequired());
    }

    public function testSolicitudPreferenciasMapperMapsBothDescriptionAliases(): void
    {
        $preferencias = SolicitudPreferenciasMapper::mapRowToEntity((object) [
            'sol_codnum' => '10',
            'id_estado' => ' ADM ',
            'descripcion' => ' Admitida ',
            'falta' => '01/02/2026',
            'observaciones' => ' Observacion ',
        ]);
        $estado = SolicitudPreferenciasMapper::mapRowToEntity((object) [
            'id_estado' => 'PEN',
            'desces' => 'Pendiente',
        ]);

        self::assertInstanceOf(SolicitudPreferencias::class, $preferencias);
        self::assertSame('Admitida', $preferencias->getDescripcionEstado());
        self::assertSame('Observacion', $preferencias->getObservaciones());
        self::assertSame('Pendiente', $estado->getDescripcionEstado());
    }

    public function testSolicitudHistorialItemMapperMapsHistorialRows(): void
    {
        $log = SolicitudHistorialItemMapper::mapRowToEntity((object) [
            'codnum' => '1',
            'sol_codnum' => '10',
            'estado_anterior' => ' PEN ',
            'estado_anterior_nombre' => ' Pendiente ',
            'estado_nuevo' => ' ADM ',
            'estado_nuevo_nombre' => ' Admitida ',
            'observaciones' => ' Observacion ',
            'usuario' => ' admin ',
            'fecha' => '01/07/2026 10:30:00',
        ]);

        self::assertInstanceOf(SolicitudHistorialItemReadModel::class, $log);
        self::assertSame('PEN', $log->getEstadoAnterior());
        self::assertSame('Admitida', $log->getEstadoNuevoNombre());
        self::assertSame('admin', $log->getUsuario());
        self::assertSame('01/07/2026 10:30', $log->getFecha()->format('d/m/Y H:i'));
    }

    public function testMappersSkipNullRowsInCollections(): void
    {
        self::assertNull(TipoCursoMapper::mapRowToEntity(null));
        self::assertCount(1, TipoCursoMapper::mapRowsToEntity([null, (object) ['codnum' => '1']]));
        self::assertNull(PeriodoMapper::mapRowToEntity(null));
        self::assertNull(AdministradorMapper::mapRowToEntity(null));
        self::assertNull(CursoMapper::mapRowToEntity(null));
        self::assertNull(SolicitudListItemMapper::mapRowToEntity(null));
        self::assertNull(SolicitudDetailMapper::mapRowToEntity(null));
        self::assertNull(SolicitudDocumentacionMapper::mapRowToEntity(null));
        self::assertNull(SolicitudPreferenciasMapper::mapRowToEntity(null));
        self::assertNull(SolicitudHistorialItemMapper::mapRowToEntity(null));
    }
}
