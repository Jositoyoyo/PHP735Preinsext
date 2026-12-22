<?php

namespace Preinsext\Presentation\Session;

use Preinsext\Domain\Entity\Persona;

class SessionData
{
    /** @var string */
    private $tipodoc;
    /** @var string */
    private $numdoc;
    /** @var string */
    private $nombre;
    /** @var string */
    private $apellidos;
    /** @var string */
    private $email;
    /** @var string */
    private $telefono;
    /** @var string */
    private $movil;
    /** @var string */
    private $referencia;
    /** @var string|null */
    private $any_anyaca;
    /** @var string */
    private $sol_codnum;
    /** @var bool */
    private $acceso = false;
    /** @var bool */
    private $indentificacion  = false;
    /** @var bool */
    private $referenciaRecordar = false;

    private function __construct(
        ?string $tipodoc, 
        ?string $numdoc,
        ?string $nombre,
        ?string $apellidos,
        ?string $email,
        ?string $telefono,
        ?string $movil,
        ?string $referencia,
        ?string $any_anyaca
    )
    {
        $this->tipodoc = $tipodoc;
        $this->numdoc = $numdoc;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->movil = $movil;
        $this->referencia = $referencia;
        $this->any_anyaca = $any_anyaca;
    }

    public static function emtpy(): self
    {
        return new self(null, null, null, null, null, null, null, null, null);
    }

    public static function fromPersonaAndAnyaca(Persona $persona, ?string $any_anyaca): self
    {
        return new self(
            $persona->getTipodoc(),
            $persona->getNumdoc(),
            $persona->getNombre(),
            $persona->getApellidos(),
            $persona->getEmail(),
            $persona->getTelefono(),
            $persona->getMovil(),
            $persona->getReferencia(),
            $any_anyaca
        );
    }

    public function setSolCodnum(?string $sol_codnum)
    {
        $this->sol_codnum = $sol_codnum;
    }

    public function setNombre(?string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function setApellidos(?string $apellidos)
    {
        $this->apellidos = $apellidos;
    }

    public function setEmail(?string $email)
    {
        $this->email = $email;
    }

    public function setAcceso(bool $acceso)
    {
        $this->acceso = $acceso;
    }

    public function setIndentificacion(bool $indentificacion)
    {
        $this->indentificacion = $indentificacion;
    }

    public function setReferenciaRecordar(bool $referenciaRecordar)
    {
        $this->referenciaRecordar = $referenciaRecordar;
    }

    public function getTipodoc() : ?string
    {
        return $this->tipodoc;
    }

    public function getNumdoc() : ?string
    {
        return $this->numdoc;
    }

    public function getNombre() : ?string
    {
        return $this->nombre;
    }

    public function getApellidos() : ?string
    {
        return $this->apellidos;
    }

    public function getEmail() : ?string
    {
        return $this->email;
    }

    public function getTelefono() : ?string
    {
        return $this->telefono;
    }

    public function getMovil() : ?string
    {
        return $this->movil;
    }

    public function getReferencia() : ?string
    {
        return $this->referencia;
    }

    public function getAnyanyaca() : ?string
    {
        return $this->any_anyaca;
    }

    public function getSolCodnum(): ?string
    {
        return $this->sol_codnum;
    }

    public function getAcceso(): bool
    {
        return $this->acceso;
    }

    public function getIndentificacion(): bool
    {
        return $this->indentificacion;
    }

    public function getReferenciaRecordar(): bool
    {
        return $this->referenciaRecordar;
    }
    
}
