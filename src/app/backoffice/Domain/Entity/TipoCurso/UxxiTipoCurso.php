<?php

namespace Backoffice\Domain\Entity\TipoCurso;

class UxxiTipoCurso
{
    /** @var string */
    private $codigo;
    /** @var string|null */
    private $nombreEs;
    /** @var string|null */
    private $nombreEn;

    public function __construct(string $codigo, ?string $nombreEs, ?string $nombreEn)
    {
        $this->codigo = $codigo;
        $this->nombreEs = $nombreEs;
        $this->nombreEn = $nombreEn;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getNombreEs(): ?string { return $this->nombreEs; }
    public function getNombreEn(): ?string { return $this->nombreEn; }
}
