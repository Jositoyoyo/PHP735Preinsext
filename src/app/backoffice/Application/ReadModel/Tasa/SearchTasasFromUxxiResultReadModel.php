<?php

namespace Backoffice\Application\ReadModel\Tasa;

class SearchTasasFromUxxiResultReadModel
{
    /** @var SearchTasaFromUxxiItemReadModel[] */
    private $items;

    /** @var int */
    private $total;
    public function __construct(array $items, int $total = 0) { $this->items = $items; $this->total = $total; }
    public function getItems(): array { return $this->items; }
    public function getTotal(): int { return $this->total; }
    public function getSelectableCount(): int
    {
        return count(array_filter($this->items, static function (SearchTasaFromUxxiItemReadModel $item): bool {
            return $item->isSelectable();
        }));
    }
}
