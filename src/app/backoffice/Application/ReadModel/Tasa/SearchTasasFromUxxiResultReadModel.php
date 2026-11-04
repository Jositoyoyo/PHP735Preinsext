<?php

namespace Backoffice\Application\ReadModel\Tasa;

class SearchTasasFromUxxiResultReadModel
{
    /** @var SearchTasaFromUxxiItemReadModel[] */
    private $items;

    public function __construct(array $items) { $this->items = $items; }
    public function getItems(): array { return $this->items; }
    public function getSelectableCount(): int
    {
        return count(array_filter($this->items, static function (SearchTasaFromUxxiItemReadModel $item): bool {
            return $item->isSelectable();
        }));
    }
}
