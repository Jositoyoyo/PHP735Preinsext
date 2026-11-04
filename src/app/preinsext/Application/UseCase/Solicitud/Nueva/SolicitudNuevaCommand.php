<?php

namespace Preinsext\Application\UseCase\Solicitud\Nueva;

class SolicitudNuevaCommand
{
    /** @var string */
    private $tipodoc;
    /** @var string */
    private $numdoc;
    /** @var string */
    private $any_anyaca;
    /** @var string */
    private $idioma;
    
    public function __construct(string $tipodoc, string $numdoc, string $any_anyaca, string $idioma = 'en')
    {
        $this->tipodoc = $tipodoc;
        $this->numdoc = $numdoc;
        $this->any_anyaca = $any_anyaca;
        $this->idioma = $idioma;
    }

    public function getTipodoc()
    {
        return $this->tipodoc;
    }

    public function getNumdoc()
    {
        return $this->numdoc;
    }

    public function getAnyAnyaca()
    {
        return $this->any_anyaca;
    }

    public function getIdioma(): string
    {
        return $this->idioma;
    }

}
