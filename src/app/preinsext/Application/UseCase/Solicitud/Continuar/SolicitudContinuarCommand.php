<?php

namespace Preinsext\Application\UseCase\Solicitud\Continuar;

class SolicitudContinuarCommand
{

    /** @var string */
    private $tipodoc;
    /** @var string */
    private $numdoc;
    
    public function __construct(string $tipodoc, string $numdoc)
    {
        $this->tipodoc = $tipodoc;
        $this->numdoc = $numdoc;
    }

    public function getTipodoc()
    {
        return $this->tipodoc;
    }

    public function getNumdoc()
    {
        return $this->numdoc;
    }

}
