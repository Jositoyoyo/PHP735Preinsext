<?php

namespace Tests\Preinsext\Unit\Domain\Entity;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Documentacion;

class DocumentacionTest extends TestCase
{
    public function testCreatePreservesAllDocumentAndUploadFields(): void
    {
        $documentacion = Documentacion::create(
            'N', 'SOL1', 'DOC2', 'scan.pdf', 'application/pdf', 'stored.pdf',
            '/uploads', '/uploads/stored.pdf', 'D2', 'pdf', '2048', 'IDENTIDAD',
            'Documento de identidad', 'S', 'S', 'S', '1'
        );

        self::assertSame('N', $documentacion->getFalta());
        self::assertSame('SOL1', $documentacion->getSolCodnum());
        self::assertSame('DOC2', $documentacion->getDocCodnum());
        self::assertSame('scan.pdf', $documentacion->getFileName());
        self::assertSame('application/pdf', $documentacion->getFileType());
        self::assertSame('stored.pdf', $documentacion->getFinalName());
        self::assertSame('/uploads', $documentacion->getUploadDir());
        self::assertSame('/uploads/stored.pdf', $documentacion->getFullPath());
        self::assertSame('D2', $documentacion->getCodalf());
        self::assertSame('pdf', $documentacion->getAllowedTypes());
        self::assertSame('2048', $documentacion->getCfgFileMaxsize());
        self::assertSame('IDENTIDAD', $documentacion->getTipo());
        self::assertSame('Documento de identidad', $documentacion->getDescripcion());
        self::assertSame('S', $documentacion->getFlgObliga());
        self::assertSame('S', $documentacion->getFlgActivo());
        self::assertSame('S', $documentacion->getFlgVisible());
        self::assertSame('1', $documentacion->getOrden());
        self::assertTrue($documentacion->isUploaded());
    }

    public function testNuevoCreatesAnUploadWithoutMetadata(): void
    {
        $documentacion = Documentacion::nuevo(
            'SOL3', 'DOC4', 'original.png', 'image/png', 'final.png', '/tmp', '/tmp/final.png'
        );

        self::assertNull($documentacion->getFalta());
        self::assertSame('SOL3', $documentacion->getSolCodnum());
        self::assertSame('DOC4', $documentacion->getDocCodnum());
        self::assertSame('original.png', $documentacion->getFileName());
        self::assertSame('image/png', $documentacion->getFileType());
        self::assertSame('final.png', $documentacion->getFinalName());
        self::assertSame('/tmp', $documentacion->getUploadDir());
        self::assertSame('/tmp/final.png', $documentacion->getFullPath());
        self::assertNull($documentacion->getCodalf());
        self::assertNull($documentacion->getAllowedTypes());
        self::assertNull($documentacion->getCfgFileMaxsize());
        self::assertNull($documentacion->getTipo());
        self::assertNull($documentacion->getDescripcion());
        self::assertNull($documentacion->getFlgObliga());
        self::assertNull($documentacion->getFlgActivo());
        self::assertNull($documentacion->getFlgVisible());
        self::assertNull($documentacion->getOrden());
        self::assertTrue($documentacion->isUploaded());
    }

    /** @dataProvider incompleteUploads */
    public function testIsUploadedRequiresBothANameAndAPath(?string $name, ?string $path): void
    {
        $documentacion = Documentacion::nuevo('SOL', 'DOC', $name, 'type', 'final', '/uploads', $path);

        self::assertFalse($documentacion->isUploaded());
    }

    public static function incompleteUploads(): array
    {
        return [
            'no name' => [null, '/uploads/file.pdf'],
            'empty name' => ['', '/uploads/file.pdf'],
            'no path' => ['file.pdf', null],
            'empty path' => ['file.pdf', ''],
            'neither' => [null, null],
        ];
    }
}
