<?php

namespace Tests\Backoffice\Unit\Application\Service\Solicitud;

use Backoffice\Application\Service\Solicitud\SolicitudDocumentDirectoryRemover;
use PHPUnit\Framework\TestCase;

class SolicitudDocumentDirectoryRemoverTest extends TestCase
{
    public function testRemoveDeletesDirectoryRecursively(): void
    {
        $baseDir = sys_get_temp_dir() . '/preinsext_delete_' . uniqid('', true);
        $nestedDir = $baseDir . '/nested';

        mkdir($nestedDir, 0777, true);
        file_put_contents($nestedDir . '/documento.txt', 'contenido');

        (new SolicitudDocumentDirectoryRemover())->remove($baseDir);

        self::assertFileNotExists($baseDir);
    }

    public function testRemoveIgnoresNullAndMissingPaths(): void
    {
        $remover = new SolicitudDocumentDirectoryRemover();

        $remover->remove(null);
        $remover->remove(sys_get_temp_dir() . '/preinsext_missing_' . uniqid('', true));

        self::assertTrue(true);
    }
}
