<?php

namespace Backoffice\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\PresupuestoPdfHtmlRendererInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Twig\Environment;

class TwigPresupuestoPdfHtmlRenderer implements PresupuestoPdfHtmlRendererInterface
{
    /** @var Environment */
    private $twig;
    /** @var string */
    private $wordmarkPath;
    /** @var string */
    private $symbolPath;

    public function __construct(Environment $twig, string $wordmarkPath, string $symbolPath)
    {
        $this->twig = $twig;
        $this->wordmarkPath = $wordmarkPath;
        $this->symbolPath = $symbolPath;
    }

    public function render(PresupuestoPdfViewData $presupuesto): string
    {
        return $this->twig->render(
            '@backoffice/pages/presupuesto/preview/index.html.twig',
            [
                'presupuesto'     => $presupuesto,
                'wordmarkDataUri' => $this->dataUri($this->wordmarkPath),
                'symbolDataUri'   => $this->dataUri($this->symbolPath),
            ]
        );
    }

    private function dataUri(string $path): string
    {
        $content = is_readable($path) ? file_get_contents($path) : false;
        if ($content === false || $content === '') {
            throw new \RuntimeException('Local PDF image could not be read.');
        }

        $extension = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        $mimeType = in_array($extension, ['jpg', 'jpeg'], true)
            ? 'image/jpeg'
            : 'image/png';

        return 'data:' . $mimeType . ';base64,' . base64_encode($content);
    }
}
