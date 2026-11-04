<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\PdfPreview\PreviewPresupuestoPdfUseCase;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoPdfPreviewController;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class PresupuestoPdfPreviewControllerTest extends TestCase
{
    public function testReturnsHtmlPreviewWithoutAttachmentHeaders(): void
    {
        $useCase = $this->createMock(PreviewPresupuestoPdfUseCase::class);
        $useCase->expects(self::once())
            ->method('execute')
            ->with('17')
            ->willReturn(Result::ok('<!doctype html><html>Preview</html>'));

        $response = (new PresupuestoPdfPreviewController($useCase))(
            new Request([], [], ['id' => '17'])
        );

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('text/html; charset=UTF-8', $response->headers->get('Content-Type'));
        self::assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        self::assertNull($response->headers->get('Content-Disposition'));
        self::assertStringContainsString('Preview', $response->getContent());
    }
}
