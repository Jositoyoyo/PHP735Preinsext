<?php

namespace Backoffice\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaGeneratorInterface;
use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaHtmlRendererInterface;
use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;
use Dompdf\Dompdf;
use Dompdf\Options;

class DompdfCartaConfirmacionMatriculaGenerator implements CartaConfirmacionMatriculaGeneratorInterface
{
    /** @var CartaConfirmacionMatriculaHtmlRendererInterface */
    private $renderer;

    public function __construct(CartaConfirmacionMatriculaHtmlRendererInterface $renderer)
    {
        $this->renderer = $renderer;
    }
    public function generate(CartaConfirmacionMatriculaViewData $viewData): GeneratedDocument
    {
        $options = new Options();
        $options->setIsRemoteEnabled(false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($this->renderer->render($viewData), 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $content = $dompdf->output();
        if ($content === '') {
            throw new \RuntimeException('Empty PDF generated.');
        }
        $safe = static function (string $value): string {
            return trim((string)preg_replace('/[^A-Za-z0-9_-]/', '-', $value), '-');
        };
        return new GeneratedDocument($content, 'confirmacion-matricula-' . $safe(date('Y-m-d')) . '.pdf');
    }
}
