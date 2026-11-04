<?php

namespace Backoffice\Application\Abstractions\Document;

use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;

interface PresupuestoPdfHtmlRendererInterface
{
    public function render(PresupuestoPdfViewData $presupuesto): string;
}
