<?php

namespace Preinsext\Application\UseCase\Solicitud\TipoCurso;

class SolicitudTipoCursoCommand
{

    /** @var string */
    private $codnum;
    /** @var string */
    private $tipo_codnum;

    public function __construct(string $codnum, string $tipo_codnum) 
    {
        $this->codnum = $codnum;
        $this->tipo_codnum = $tipo_codnum;
    }

    public function getCodnum()
    {
        return $this->codnum;
    }

    public function getTipoCodnum()
    {
        return $this->tipo_codnum;
    }
}
