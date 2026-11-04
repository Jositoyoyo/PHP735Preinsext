<?php

namespace Backoffice\Application\UseCase\Presupuesto\SelectableTasa;

use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;

use Base\Shared\Application\Result\Result;

class ListSelectablePresupuestoTasasUseCase
{
    /** @var SelectablePresupuestoTasaRepositoryInterface */
    private $tasas;

    public function __construct(SelectablePresupuestoTasaRepositoryInterface $tasas)
    {
        $this->tasas = $tasas;
    }

    public function execute(string $anyoAcademico): Result
    {
        try {
            return Result::ok($this->tasas->findByAcademicYear($anyoAcademico));
        } catch (\Throwable $exception) {
            return Result::error(
                'backoffice.presupuestos.messages.rates_load_failed'
            );
        }
    }
}
