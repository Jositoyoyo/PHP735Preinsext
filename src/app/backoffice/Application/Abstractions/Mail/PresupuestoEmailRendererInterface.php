<?php

namespace Backoffice\Application\Abstractions\Mail;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;

interface PresupuestoEmailRendererInterface
{
    public function render(Presupuesto $presupuesto, ?string $note): array;
}
