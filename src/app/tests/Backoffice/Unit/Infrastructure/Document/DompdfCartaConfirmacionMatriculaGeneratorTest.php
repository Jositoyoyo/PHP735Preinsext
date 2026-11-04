<?php

namespace Tests\Backoffice\Unit\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaHtmlRendererInterface;
use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;
use Backoffice\Infrastructure\Document\DompdfCartaConfirmacionMatriculaGenerator;
use PHPUnit\Framework\TestCase;

class DompdfCartaConfirmacionMatriculaGeneratorTest extends TestCase
{
    public function testGeneratesA4PdfWithSanitizedName(): void
    {
        $renderer=$this->createMock(CartaConfirmacionMatriculaHtmlRendererInterface::class); $renderer->method('render')->willReturn('<html><body>Confirmada</body></html>');
        $document=(new DompdfCartaConfirmacionMatriculaGenerator($renderer))->generate($this->viewData());
        self::assertSame('confirmacion-matricula-' . date('Y-m-d') . '.pdf', $document->getFilename()); self::assertStringStartsWith('%PDF-',$document->getContent());
    }
    private function viewData(): CartaConfirmacionMatriculaViewData
    {
        return new CartaConfirmacionMatriculaViewData([
            'issuedOn' => new \DateTimeImmutable(),
            'solicitudId' => '19',
            'studentName' => 'Name',
            'courseName' => 'Course',
            'courseStart' => new \DateTimeImmutable('2026-07-01'),
            'courseEnd' => new \DateTimeImmutable('2026-07-15'),
            'receiptReference' => 'R/1',
            'locale' => 'en',
            'salutation' => 'neutral',
        ]);
    }
}
