<?php

namespace Backoffice\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaHtmlRendererInterface;
use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;
use Twig\Environment;

class TwigCartaConfirmacionMatriculaHtmlRenderer implements CartaConfirmacionMatriculaHtmlRendererInterface
{
    /** @var Environment */
    private $twig;
    /** @var string */
    private $wordmarkPath;
    /** @var string */
    private $symbolPath;
    /** @var string */
    private $campusPath;
    /** @var string */
    private $residencePath;

    public function __construct(
        Environment $twig,
        string $wordmarkPath,
        string $symbolPath,
        string $campusPath,
        string $residencePath
    ) {
        $this->twig = $twig;
        $this->wordmarkPath = $wordmarkPath;
        $this->symbolPath = $symbolPath;
        $this->campusPath = $campusPath;
        $this->residencePath = $residencePath;
    }

    public function render(CartaConfirmacionMatriculaViewData $viewData): string
    {
        return $this->twig->render('@backoffice/pages/recibo/carta/index.html.twig', [
            'carta' => $viewData->toArray(),
            'wordmarkDataUri' => $this->dataUri($this->wordmarkPath),
            'symbolDataUri' => $this->dataUri($this->symbolPath),
            'campusDataUri' => $this->dataUri($this->campusPath),
            'residenceDataUri' => $this->dataUri($this->residencePath),
        ]);
    }

    private function dataUri(string $path): string
    {
        $content = is_readable($path) ? file_get_contents($path) : false;
        if ($content === false || $content === '') {
            throw new \RuntimeException('Local confirmation letter image could not be read.');
        }
        return 'data:image/jpeg;base64,' . base64_encode($content);
    }
}
