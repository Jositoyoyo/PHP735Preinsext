<?php

namespace Backoffice\Application\ReadModel\Administrador;

class AdministradorListResultReadModel
{
    /** @var AdministradorListItemReadModel[] */
    private $items;

    /**
     * @param AdministradorListItemReadModel[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @return AdministradorListItemReadModel[]
     */
    public function getItems(): array
    {
        return $this->items;
    }
}
