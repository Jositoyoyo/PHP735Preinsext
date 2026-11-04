<?php

namespace Backoffice\Application\ReadModel\Curso;

class CursoListResultReadModel
{
    /** @var CursoListItemReadModel[] */
    private $items;

    /**
     * @param CursoListItemReadModel[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @return CursoListItemReadModel[]
     */
    public function getItems(): array
    {
        return $this->items;
    }
}
