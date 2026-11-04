<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Recibo;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\UseCase\Recibo\Carta\GenerateCartaConfirmacionMatriculaUseCase;
use Backoffice\Presentation\Controller\Recibo\ReciboGenerateCartaController;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class ReciboGenerateCartaControllerTest extends TestCase
{
    public function testReturnsCurrentPdfResponseForSolicitudAttribute(): void
    {
        $document = new GeneratedDocument('%PDF-test', 'letter.pdf');
        $useCase = $this->createMock(GenerateCartaConfirmacionMatriculaUseCase::class);
        $useCase->expects(self::once())->method('execute')->with('19')->willReturn(Result::ok($document));
        $request = new Request();
        $request->attributes->set('solicitudId', '19');

        $response = (new ReciboGenerateCartaController($useCase))($request);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('application/pdf;', $response->headers->get('Content-Type'));
        self::assertSame('inline', $response->headers->get('Content-Disposition'));
        self::assertSame('%PDF-test', $response->getContent());
    }
}
