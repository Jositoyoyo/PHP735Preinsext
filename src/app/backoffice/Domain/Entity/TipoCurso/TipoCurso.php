<?php

namespace Backoffice\Domain\Entity\TipoCurso;

class TipoCurso
{
    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $codalf;
    /** @var string|null */
    private $nomes;
    /** @var string|null */
    private $nomen;
    /** @var string|null */
    private $desces;
    /** @var string|null */
    private $descen;
    /** @var string|null */
    private $activo;
    /** @var string|null */
    private $tipoCodalf;

    private function __construct(
        ?string $codnum,
        ?string $codalf,
        ?string $nomes,
        ?string $nomen,
        ?string $desces,
        ?string $descen,
        ?string $activo,
        ?string $tipoCodalf
    ) {
        $this->codnum = $codnum;
        $this->codalf = $codalf;
        $this->nomes = $nomes;
        $this->nomen = $nomen;
        $this->desces = $desces;
        $this->descen = $descen;
        $this->activo = $activo;
        $this->tipoCodalf = $tipoCodalf;
    }

    public static function create(
        ?string $codnum,
        ?string $codalf,
        ?string $nomes,
        ?string $nomen,
        ?string $desces,
        ?string $descen,
        ?string $activo,
        ?string $tipoCodalf
    ): self {
        return new self($codnum, $codalf, $nomes, $nomen, $desces, $descen, $activo, $tipoCodalf);
    }

    public function isActivo(): bool
    {
        return $this->activo === 'S';
    }

    public function getCodnum(): ?string
    {
        return $this->codnum;
    }

    public function getCodalf(): ?string
    {
        return $this->codalf;
    }

    public function getNombre(): ?string
    {
        return $this->nomes;
    }

    public function getDescripcion(): ?string
    {
        return $this->desces;
    }

    public function getNomes(): ?string
    {
        return $this->nomes;
    }

    public function getNomen(): ?string
    {
        return $this->nomen;
    }

    public function getDesces(): ?string
    {
        return $this->desces;
    }

    public function getDescen(): ?string
    {
        return $this->descen;
    }

    public function getActivo(): ?string
    {
        return $this->activo;
    }

    public function getTipoCodalf(): ?string
    {
        return $this->tipoCodalf;
    }
}
