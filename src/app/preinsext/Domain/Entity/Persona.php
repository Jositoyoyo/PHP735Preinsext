<?php

namespace Preinsext\Domain\Entity;

class Persona
{
    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $tipodoc;
    /** @var string|null */
    private $numdoc;
    /** @var string|null */
    private $nombre;
    /** @var string|null */
    private $apellido1;
    /** @var string|null */
    private $apellido2;
    /** @var string|null */
    private $sexo;
    /** @var string|null */
    private $datnacto;
    /** @var string|null */
    private $pai_nacional;
    /** @var string|null */
    private $pai_dom;
    /** @var string|null */
    private $domdom;
    /** @var string|null */
    private $numdom;
    /** @var string|null */
    private $cpodom;
    /** @var string|null */
    private $prvdom;
    /** @var string|null */
    private $email;
    /** @var string|null */
    private $telefono;
    /** @var string|null */
    private $movil;
    /** @var string|null */
    private $referencia;

    private function __construct()
    {
        $this->codnum = null;
    }

    public static function create(
        ?string $tipodoc,
        ?string $numdoc,
        ?string $nombre,
        ?string $apellido1,
        ?string $apellido2,
        ?string $sexo,
        ?string $datnacto,
        ?string $pai_nacional,
        ?string $pai_dom,
        ?string $domdom,
        ?string $numdom,
        ?string $cpodom,
        ?string $prvdom,
        ?string $email,
        ?string $telefono,
        ?string $movil
    ): self {
        $self = new self();
        $self->tipodoc = $tipodoc;
        $self->numdoc = $numdoc;
        $self->nombre = $nombre;
        $self->apellido1 = $apellido1;
        $self->apellido2 = $apellido2;
        $self->sexo = $sexo;
        $self->datnacto = $datnacto;
        $self->pai_nacional = $pai_nacional;
        $self->pai_dom = $pai_dom;
        $self->domdom = $domdom;
        $self->numdom = $numdom;
        $self->cpodom = $cpodom;
        $self->prvdom = $prvdom;
        $self->email = $email;
        $self->telefono = $telefono;
        $self->movil = $movil;
        return $self;
    }

    public static function createFromSolicitud(
        ?string $tipodoc,
        ?string $numdoc,
        ?string $nombre,
        ?string $apellidos,
        ?string $datnacto,
        ?string $pai_nacional,
        ?string $pai_dom,
        ?string $domdom,
        ?string $email,
        ?string $telefono,
        ?string $movil,
        ?string $referencia
    ): self {
        $self = new self();
        $self->tipodoc = $tipodoc;
        $self->numdoc = $numdoc;
        $self->nombre = $nombre;
        $self->apellido1 = $apellidos;
        $self->datnacto = $datnacto;
        $self->pai_nacional = $pai_nacional;
        $self->pai_dom = $pai_dom;
        $self->domdom = $domdom;
        $self->email = $email;
        $self->telefono = $telefono;
        $self->movil = $movil;
        $self->referencia = $referencia;
        return $self;
    }

    public static function nueva(?string $tipodoc, ?string $numdoc): self
    {
        $self = new self();
        $self->tipodoc = $tipodoc;
        $self->numdoc = $numdoc;
        return $self;
    }

    public function getApellidosCompletos(): ?string
    {
        return $this->apellido2 ? $this->apellido1 . ' ' . $this->apellido2 : $this->apellido1;
    }

    // =========================
    // 🔓 GETTERS
    // =========================
    public function getCodnum(): ?string
    {
        return $this->codnum;
    }

    public function getTipodoc(): string
    {
        return $this->tipodoc;
    }

    public function getNumdoc(): string
    {
        return $this->numdoc;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function getApellido1(): ?string
    {
        return $this->apellido1;
    }

    public function getApellido2(): ?string
    {
        return $this->apellido2;
    }

    public function getSexo(): ?string
    {
        return $this->sexo;
    }

    public function getDatnato(): ?string
    {
        return $this->datnacto;
    }

    public function getPaiNacional(): ?string
    {
        return $this->pai_nacional;
    }

    public function getPaiDom(): ?string
    {
        return $this->pai_dom;
    }

    public function getDomdom(): ?string
    {
        return $this->domdom;
    }

    public function getNumdom(): ?string
    {
        return $this->numdom;
    }

    public function getCpdom(): ?string
    {
        return $this->cpodom;
    }

    public function getPrvdom(): ?string
    {
        return $this->prvdom;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function getMovil(): ?string
    {
        return $this->movil;
    }

    public function getReferencia(): ?string
    {
        return $this->referencia;
    }

    // -------------------
    // Métodos de negocio
    // -------------------
    public function getApellidos(): ?string
    {
        return $this->apellido1 . ($this->apellido2 ? ' ' . $this->apellido2 : '');
    }

    public function getNombreCompleto(): ?string
    {
        return $this->nombre . ' ' . $this->getApellidos();
    }

    public function getNombreCompletoConDocumento(): ?string
    {
        return $this->getNombreCompleto() . ' (' . $this->tipodoc . ': ' . $this->numdoc . ')';
    }

    public function getDireccionCompleta(): ?string
    {
        $direccion = $this->domdom;
        if($this->numdom)
        {
            $direccion .= ' nº ' . $this->numdom;
        }
        return $direccion;
    }
}
