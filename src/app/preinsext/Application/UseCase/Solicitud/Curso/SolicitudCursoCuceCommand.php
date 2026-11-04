<?php

namespace Preinsext\Application\UseCase\Solicitud\Curso;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class SolicitudCursoCuceCommand
{

    /** @var string */
    private $sol_codnum;
    /** @var string */
    private $curso_codnum;
    /** @var string */
    private $otra_fecha;
    /**
     * @var string
     *
     * @Assert\Date(message="otra_fini.invalid")
     */
    private $otra_fini;
    /**
     * @var string
     *
     * @Assert\Date(message="otra_ffin.invalid")
     */
    private $otra_ffin;

    public function __construct(
        string $sol_codnum, 
        string $curso_codnum,
        string $otra_fecha,
        string $otra_fini,
        string $otra_ffin
    )
    {
        $this->sol_codnum   = $sol_codnum;
        $this->curso_codnum = $curso_codnum;
        $this->otra_fecha   = $otra_fecha;
        $this->otra_fini    = $otra_fini;
        $this->otra_ffin    = $otra_ffin;
    }

    public function getSolCodnum()
    {
        return $this->sol_codnum;
    }

    public function getCursoCodnum()
    {
        return $this->curso_codnum;
    }

    public function getOtraFecha()
    {
        return $this->otra_fecha;
    }

    public function getOtraFini()
    {
        return $this->otra_fini;
    }

    public function getOtraFfin()
    {
        return $this->otra_ffin;
    }


    /**
     * @Assert\Callback
     */
    public function validateDocumento(ExecutionContextInterface $context) : void
    {

         if (!$this->curso_codnum && !$this->otra_fecha) 
         {
             $context->buildViolation("form.curso_codnum")->atPath('curso_codnum')->addViolation();
             $context->buildViolation("form.otra_fecha")->atPath('otra_fecha')->addViolation();
             return;
         }  

        if ($this->otra_fecha === 'S') 
        {
            $today     = new \DateTime();
            $otra_fini = new \DateTime($this->otra_fini);
            $otra_ffin = new \DateTime($this->otra_ffin);

            if($otra_fini < $today || $otra_fini > $otra_ffin)
            {
                $context->buildViolation("form.otra_fini_future")->atPath('otra_fini')->addViolation();
            }
            if($otra_ffin < $today)
            {
                $context->buildViolation("form.otra_ffin")->atPath('otra_ffin')->addViolation();
            }
        }
    }

}
