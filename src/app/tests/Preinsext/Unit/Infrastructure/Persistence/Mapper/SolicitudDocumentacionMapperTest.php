<?php

namespace Tests\Preinsext\Unit\Infrastructure\Persistence\Mapper;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudDocumentacionMapper;

class SolicitudDocumentacionMapperTest extends TestCase
{
    public function testMapsSolicitudDocumentacionRowToDocumentacion(): void
    {
        $documentacion = SolicitudDocumentacionMapper::mapRowToEntity((object) [
            'falta' => '2026-07-17',
            'sol_codnum' => '100',
            'doc_codnum' => '1',
            'file_name' => 'dni.pdf',
            'file_type' => 'pdf',
            'final_name' => '100_doc_dni.pdf',
            'upload_dir' => '/tmp/preinsext',
            'full_path' => '/tmp/preinsext/100_doc_dni.pdf',
            'codalf' => 'doc_dni',
            'allowed_types' => 'pdf,jpg',
            'cfg_file_maxsize' => '2048',
            'tipo' => 'Documento identificativo',
            'descripcion' => 'Documento de identidad',
            'flgobliga' => 'S',
            'flgactivo' => 'S',
            'flgvisible' => 'S',
            'orden' => '1',
        ]);

        self::assertInstanceOf(Documentacion::class, $documentacion);
        self::assertSame('2026-07-17', $documentacion->getFalta());
        self::assertSame('100', $documentacion->getSolCodnum());
        self::assertSame('1', $documentacion->getDocCodnum());
        self::assertSame('dni.pdf', $documentacion->getFileName());
        self::assertSame('pdf', $documentacion->getFileType());
        self::assertSame('100_doc_dni.pdf', $documentacion->getFinalName());
        self::assertSame('/tmp/preinsext', $documentacion->getUploadDir());
        self::assertSame('/tmp/preinsext/100_doc_dni.pdf', $documentacion->getFullPath());
        self::assertSame('doc_dni', $documentacion->getCodalf());
        self::assertSame('pdf,jpg', $documentacion->getAllowedTypes());
        self::assertSame('2048', $documentacion->getCfgFileMaxsize());
        self::assertSame('Documento identificativo', $documentacion->getTipo());
        self::assertSame('Documento de identidad', $documentacion->getDescripcion());
        self::assertSame('S', $documentacion->getFlgObliga());
        self::assertSame('1', $documentacion->getOrden());
    }

    public function testMapsLegacyTipoAndDescripcionColumns(): void
    {
        $documentacion = SolicitudDocumentacionMapper::mapRowToEntity((object) [
            'doc_codnum' => '2',
            'codalf' => 'doc_autorizacion',
            'tipoes' => 'Autorizacion',
            'desces' => 'Autorizacion de padres',
        ]);

        self::assertInstanceOf(Documentacion::class, $documentacion);
        self::assertSame('2', $documentacion->getDocCodnum());
        self::assertSame('doc_autorizacion', $documentacion->getCodalf());
        self::assertSame('Autorizacion', $documentacion->getTipo());
        self::assertSame('Autorizacion de padres', $documentacion->getDescripcion());
    }

    public function testReturnsNullWhenRowIsNull(): void
    {
        self::assertNull(SolicitudDocumentacionMapper::mapRowToEntity(null));
    }
}
