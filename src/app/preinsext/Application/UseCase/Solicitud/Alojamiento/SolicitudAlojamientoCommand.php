<?php

namespace Preinsext\Application\UseCase\Solicitud\Alojamiento;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class SolicitudAlojamientoCommand
{

    /** @var string */
    private $codnum;
    /** @var string */
    private $aloj_check;
    /** @var string|null */
    private $aloj_tipo;
    /**
     * @var string|null
     *
     * @Assert\Date(message="datnacto.invalid")
     */
    private $aloj_fini;
    /** @var string|null */
    private $aloj_ffin;
    /**
     * @var string
     *
     * @Assert\Choice(choices={"S", "N"}, message="app.validation.alojamiento_familia")
     */
    private $aloj_familia;
    /** @var string */
    private $aloj_no_check;

    public function __construct(array $data, ?string $codnum)
    {
        $this->codnum        = $codnum ?? '';
        $this->aloj_tipo     = $data['aloj_tipo'] ?? null;
        $this->aloj_fini     = $data['aloj_fini'] ?? null;
        $this->aloj_ffin     = $data['aloj_ffin'] ?? null;
        $this->aloj_familia  = 'N';
        $this->aloj_check    = empty($data['aloj_check']) ? 'N' : 'S';
        $this->aloj_no_check = empty($data['aloj_no_check']) ? 'N' : 'S';

    }

    public function getCodnum()
    {
        return $this->codnum;
    }

    public function getAlojCheck()
    {
        return $this->aloj_check;
    }

    public function getAlojTipo()
    {
        return $this->aloj_tipo;
    }

    public function getAlojFini()
    {
        return $this->aloj_fini;
    }

    public function getAlojFfin()
    {
        return $this->aloj_ffin;
    }

    public function getAlojFamilia()
    {
        return $this->aloj_familia;
    }

    public function getAlojNoCheck()
    {
        return $this->aloj_no_check;
    }

    /**
     * @Assert\Callback
     */
    public function validateDocumento(ExecutionContextInterface $context): void
    {
        if ($this->aloj_check !== 'S' && $this->aloj_no_check !== 'S') 
        {
            $context->buildViolation('app.validation.alojamiento_opcion')
                ->atPath('aloj_check')
                ->addViolation();
        }

        if ($this->aloj_check === 'S') 
        {

            if (!$this->aloj_tipo) 
            {
                $context->buildViolation('app.validation.alojamiento_tipo')
                    ->atPath('aloj_tipo')
                    ->addViolation();
            }

            if (!$this->aloj_fini) 
            {
                $context->buildViolation('app.validation.alojamiento_fecha_inicio')
                    ->atPath('aloj_fini')
                    ->addViolation();
            }

            if (!$this->aloj_ffin) {
                $context->buildViolation('app.validation.alojamiento_fecha_fin')
                    ->atPath('aloj_ffin')
                    ->addViolation();
            }

            if ($this->aloj_fini && $this->aloj_ffin) 
            {
                $today     = new \DateTime();
                $aloj_fini = new \DateTime($this->aloj_fini);
                $aloj_ffin = new \DateTime($this->aloj_ffin);

                if ($aloj_fini < $today) 
                {
                    $context->buildViolation('app.validation.alojamiento_fecha_inicio_pasada')
                        ->atPath('aloj_fini')
                        ->addViolation();
                }
                if ($aloj_ffin < $today) 
                {
                    $context->buildViolation('app.validation.alojamiento_fecha_fin_pasada')
                        ->atPath('aloj_ffin')
                        ->addViolation();
                }
                if ($aloj_fini > $aloj_ffin) 
                {
                    $context->buildViolation('app.validation.alojamiento_fechas_orden')
                        ->atPath('aloj_fini')
                        ->addViolation();
                }
            }
           
        } 
    }
}
