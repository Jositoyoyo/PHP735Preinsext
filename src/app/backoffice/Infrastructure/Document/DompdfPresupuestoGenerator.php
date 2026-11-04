<?php

namespace Backoffice\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\Abstractions\Document\PresupuestoPdfHtmlRendererInterface;
use Backoffice\Application\Abstractions\Document\PresupuestoPdfGeneratorInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Dompdf\Dompdf;
use Dompdf\Options;

class DompdfPresupuestoGenerator implements PresupuestoPdfGeneratorInterface
{

    /** @var PresupuestoPdfHtmlRendererInterface */
    private $htmlRenderer;

    public function __construct(PresupuestoPdfHtmlRendererInterface $htmlRenderer)
    {
        $this->htmlRenderer = $htmlRenderer;
    }

    public function generate(PresupuestoPdfViewData $presupuesto): GeneratedDocument
    {

        $html = $this->htmlRenderer->render($presupuesto);

        $options = new Options();
        $options->setIsRemoteEnabled(false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $content = $dompdf->output();

        if (($content = $dompdf->output()) === '') 
        {
            throw new \RuntimeException('Empty PDF generated.');
        }

        $filename = strtolower(preg_replace('/[^A-Za-z0-9_-]/', '-', $presupuesto->getNumero())) . '-v' . $presupuesto->getVersion() . '.pdf';
        return new GeneratedDocument($content, $filename);

    }

}
