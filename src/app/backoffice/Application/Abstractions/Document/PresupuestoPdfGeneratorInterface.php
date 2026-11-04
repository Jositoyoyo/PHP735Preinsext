<?php

namespace Backoffice\Application\Abstractions\Document;

use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;

interface PresupuestoPdfGeneratorInterface
{
    public function generate(PresupuestoPdfViewData $presupuesto): GeneratedDocument;
}
