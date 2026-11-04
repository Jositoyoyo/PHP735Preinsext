<?php

namespace Preinsext\Application\UseCase\Solicitud\Registrar;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class SolicitudRegistrarCommand
{

    /** @var string */
    private $codnum;

    /** @var string */
    private $idioma_formulario;

    /**
     * @var string
     *
     * @Assert\NotBlank(message="documentos.acepto_condiciones_obligatorio")
     */
    private $acepto_condiciones;
    /** @var string */
    private $consiento_imagen;

    public function __construct(string $codnum, string $idioma_formulario, array $data = [])
    {
        $this->codnum             = $codnum;
        $this->idioma_formulario  = $idioma_formulario;
        $this->acepto_condiciones = isset($data['acepto_condiciones']) ? 'S' : 'N';
        $this->consiento_imagen   = isset($data['consiento_imagen']) ? 'S' : 'N';
    }

    public function getCodnum()
    {
        return $this->codnum;
    }

    public function getIdiomaFormulario()
    {
        return $this->idioma_formulario;
    }

    public function getAceptoCondiciones()
    {
        return $this->acepto_condiciones;
    }

    public function getConsientoImagen()
    {
        return $this->consiento_imagen;
    }

    /**
     * @Assert\Callback
     */
    public function validateDocumento(ExecutionContextInterface $context) : void
    {

        if($this->acepto_condiciones !== 'S')
        {
            $context->buildViolation("documentos.acepto_condiciones_obligatorio")->atPath('acepto_condiciones')->addViolation();
        }

    }

}
