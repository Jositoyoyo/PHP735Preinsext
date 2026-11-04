<?php

namespace Tests\Preinsext\Unit\Presentation\Pdf;

use PHPUnit\Framework\TestCase;
use Preinsext\Presentation\Pdf\DompdfWrapper;

class DompdfWrapperTest extends TestCase
{
    public function testCreatesPdfDownloadResponse(): void
    {
        $response = (new DompdfWrapper())->createDownloadResponse(
            '<html><body>Resguardo de prueba</body></html>',
            'resguardo.pdf'
        );

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('application/pdf', $response->headers->get('Content-Type'));
        self::assertSame(
            'attachment; filename=resguardo.pdf',
            $response->headers->get('Content-Disposition')
        );
        self::assertStringStartsWith('%PDF-', (string) $response->getContent());
    }

    public function testSanitizesUnsafeFilenameCharacters(): void
    {
        $response = (new DompdfWrapper())->createDownloadResponse(
            '<html><body>Resguardo de prueba</body></html>',
            "resguardo/2026\r\n.pdf"
        );

        self::assertSame(
            'attachment; filename=resguardo_2026_.pdf',
            $response->headers->get('Content-Disposition')
        );
    }
}
