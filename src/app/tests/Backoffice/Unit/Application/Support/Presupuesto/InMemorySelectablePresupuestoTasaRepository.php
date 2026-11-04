<?php

namespace Tests\Backoffice\Unit\Application\Support\Presupuesto;

use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;

class InMemorySelectablePresupuestoTasaRepository implements
    SelectablePresupuestoTasaRepositoryInterface
{
    /** @var SelectablePresupuestoTasaReadModel[] */
    private $rates;
    /** @var bool */
    private $fail;

    public function __construct(array $rates = [], bool $fail = false)
    {
        $this->rates = $rates;
        $this->fail = $fail;
    }

    public function findByAcademicYear(string $anyoAcademico): array
    {
        if ($this->fail) {
            throw new \RuntimeException('Read failed.');
        }

        return $this->rates;
    }

    public function findByIds(array $ids): array
    {
        if ($this->fail) {
            throw new \RuntimeException('Read failed.');
        }
        $wanted = array_fill_keys(array_map('strval', $ids), true);

        return array_values(array_filter(
            $this->rates,
            function (SelectablePresupuestoTasaReadModel $rate) use ($wanted): bool {
                return isset($wanted[(string) $rate->getId()]);
            }
        ));
    }
}
