<?php

namespace Preinsext\Application\ReadModel;

class TipoCursoReadModel
{
    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $codalf;
    /** @var string|null */
    private $nombre;
    /** @var string|null */
    private $descripcion;
    /** @var string|null */
    private $activo;
    /** @var string|null */
    private $tipoCodalf;

    private function __construct(?string $codnum, ?string $codalf, ?string $nombre, ?string $descripcion, ?string $activo, ?string $tipoCodalf)
    {
        $this->codnum = $codnum;
        $this->codalf = $codalf;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->activo = $activo;
        $this->tipoCodalf = $tipoCodalf;
    }

    public static function create(
        ?string $codnum,
        ?string $codalf,
        ?string $nombre,
        ?string $descripcion,
        ?string $activo,
        ?string $tipoCodalf
    ): self {
        return new self($codnum, $codalf, $nombre, $descripcion, $activo, $tipoCodalf);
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
        return $this->nombre;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getTipoCodalf(): ?string
    {
        return $this->tipoCodalf;
    }
}
