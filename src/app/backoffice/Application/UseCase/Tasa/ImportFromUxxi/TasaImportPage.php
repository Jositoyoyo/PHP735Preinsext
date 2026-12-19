<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

class TasaImportPage
{
    /** @var int */
    public $page;
    /** @var int */
    public $limit;
    /** @var string */
    public $sort;
    /** @var string */
    public $direction;

    public function __construct(int $page = 1, int $limit = 100, string $sort = 'curso', string $direction = 'ASC')
    {
        if ($page < 1 || $page > 1000000 || !in_array($limit, [100, 200, 500], true) || !in_array($sort, ['curso', 'importe'], true) || !in_array($direction, ['ASC', 'DESC'], true)) {
            throw new \InvalidArgumentException('Invalid fee pagination.');
        }
        $this->page = $page;
        $this->limit = $limit;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public static function fromArray(array $data): self
    {
        $page = $data['page'] ?? '1';
        $limit = $data['limit'] ?? '100';
        $sort = $data['sort'] ?? 'curso';
        $direction = $data['direction'] ?? 'ASC';
        if (!is_scalar($page) || !is_scalar($limit) || !is_string($sort) || !is_string($direction)
            || !preg_match('/^[1-9][0-9]{0,6}$/D', (string) $page) || !preg_match('/^(100|200|500)$/D', (string) $limit)) {
            throw new \InvalidArgumentException('Invalid fee pagination.');
        }
        return new self((int) $page, (int) $limit, $sort, $direction);
    }
}
