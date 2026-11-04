<?php

namespace Preinsext\Application\UseCase\Solicitud\Curso;

class SolicitudCursoCefeCommand
{

    /** @var string */
    private $codnum;
    /** @var string */
    private $curso_codnum;

    public function __construct(
        string $codnum, 
        string $curso_codnum
    )
    {
        $this->codnum = $codnum;
        $this->curso_codnum = $curso_codnum;
    }

    public function getCodnum()
    {
        return $this->codnum;
    }

    public function getCursoCodnum()
    {
        return $this->curso_codnum;
    }

}
