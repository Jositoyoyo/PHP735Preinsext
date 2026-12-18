<?php

namespace Backoffice\Domain\Entity\Centro;

class Centro
{
    /** @var string */
    private $codnum;
    /** @var string|null */
    private $nombre;

    public function __construct(string $codnum, ?string $nombre)
    {
        $this->codnum = $codnum;
        $this->nombre = $nombre;
    }

    public function getCodnum(): string { return $this->codnum; }
    public function getNombre(): ?string { return $this->nombre; }
}
