<?php

namespace Tests\Backoffice\Unit\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\PresupuestoPdfHtmlRendererInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Backoffice\Infrastructure\Document\DompdfPresupuestoGenerator;
use PHPUnit\Framework\TestCase;

class DompdfPresupuestoGeneratorTest extends TestCase
{
    public function testGeneratesPdfWithStableContractAndLocalResources(): void
    {
        $renderer = $this->createMock(PresupuestoPdfHtmlRendererInterface::class);
        $renderer->expects(self::once())
            ->method('render')
            ->with(self::isInstanceOf(PresupuestoPdfViewData::class))
            ->willReturn('<!doctype html><html><body>Presupuesto</body></html>');
        $generator = new DompdfPresupuestoGenerator($renderer);

        $document = $generator->generate($this->viewData());

        self::assertSame('pre-2026-000001-v2.pdf', $document->getFilename());
        self::assertSame('application/pdf', $document->getMimeType());
        self::assertStringStartsWith('%PDF-', $document->getContent());
        self::assertGreaterThan(100, strlen($document->getContent()));
    }

    public function testGeneratesMultipagePdfForLongTable(): void
    {
        $rows = str_repeat(
            '<tr><td>Long line with enough text to exercise wrapping and pagination</td><td>10.00</td></tr>',
            150
        );
        $renderer = $this->createMock(PresupuestoPdfHtmlRendererInterface::class);
        $renderer->method('render')->willReturn(
            '<!doctype html><html><head><style>'
            . '@page { margin: 18mm; } thead { display: table-header-group; } '
            . 'tr { page-break-inside: avoid; } table { border-collapse: collapse; width: 100%; } '
            . 'td, th { border: 1px solid #111; padding: 4px; }'
            . '</style></head><body><table><thead><tr><th>Concept</th><th>Amount</th></tr></thead>'
            . '<tbody>' . $rows . '</tbody></table><div id="final-blocks">Total and payment</div></body></html>'
        );
        $generator = new DompdfPresupuestoGenerator($renderer);

        $document = $generator->generate($this->viewData());
        $pageCount = preg_match_all('/\/Type\s*\/Page\b/', $document->getContent(), $matches);

        self::assertGreaterThan(1, $pageCount);
        self::assertStringStartsWith('%PDF-', $document->getContent());
    }

    private function viewData(): PresupuestoPdfViewData
    {
        return new PresupuestoPdfViewData(
            'PRE-2026-000001',
            '2',
            'es',
            new \DateTimeImmutable('2026-06-02'),
            '2026-27',
            'Student',
            ['Street'],
            'C001',
            'Course',
            'Course type',
            [],
            '10.00',
            'EUR'
        );
    }

}
