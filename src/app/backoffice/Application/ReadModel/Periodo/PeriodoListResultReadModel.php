<?php

namespace Backoffice\Application\ReadModel\Periodo;

class PeriodoListResultReadModel
{
    /** @var PeriodoListItemReadModel[] */
    private $items;

    /**
     * @param PeriodoListItemReadModel[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @return PeriodoListItemReadModel[]
     */
    public function getItems(): array
    {
        return $this->items;
    }
}
