<?php

namespace Preinsext\Application\ReadModel;

class TipoCursoReadModel
{
    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $anyAnyaca;
    /** @var string|null */
    private $nombre;
    /** @var string|null */
    private $descripcion;
    /** @var string|null */
    private $activo;
    /** @var string|null */
    private $tipoCodalf;

    private function __construct(?string $codnum, ?string $nombre, ?string $descripcion, ?string $activo, ?string $tipoCodalf, ?string $anyAnyaca)
    {
        $this->codnum = $codnum;
        $this->anyAnyaca = $anyAnyaca;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->activo = $activo;
        $this->tipoCodalf = $tipoCodalf;
    }

    public static function create(
        ?string $codnum,
        ?string $nombre,
        ?string $descripcion,
        ?string $activo,
        ?string $tipoCodalf,
        ?string $anyAnyaca
    ): self {
        return new self($codnum, $nombre, $descripcion, $activo, $tipoCodalf, $anyAnyaca);
    }

    public function isActivo(): bool
    {
        return $this->activo === 'S';
    }

    public function getCodnum(): ?string
    {
        return $this->codnum;
    }

    public function getAnyAnyaca(): ?string
    {
        return $this->anyAnyaca;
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
