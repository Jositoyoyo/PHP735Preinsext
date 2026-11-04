<?php

namespace Backoffice\Application\ReadModel\TipoCurso;

class TipoCursoListResultReadModel
{
    /** @var TipoCursoListItemReadModel[] */
    private $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @return TipoCursoListItemReadModel[]
     */
    public function getItems(): array
    {
        return $this->items;
    }
}
