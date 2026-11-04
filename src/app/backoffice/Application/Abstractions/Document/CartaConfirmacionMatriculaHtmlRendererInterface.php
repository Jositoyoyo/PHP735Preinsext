<?php

namespace Backoffice\Application\Abstractions\Document;

use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;

interface CartaConfirmacionMatriculaHtmlRendererInterface
{
    public function render(CartaConfirmacionMatriculaViewData $viewData): string;
}
