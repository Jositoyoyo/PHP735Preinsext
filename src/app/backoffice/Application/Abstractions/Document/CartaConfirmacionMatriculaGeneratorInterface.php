<?php

namespace Backoffice\Application\Abstractions\Document;

use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;

interface CartaConfirmacionMatriculaGeneratorInterface
{
    public function generate(CartaConfirmacionMatriculaViewData $viewData): GeneratedDocument;
}
