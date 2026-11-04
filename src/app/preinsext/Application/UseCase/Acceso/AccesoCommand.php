<?php

namespace Preinsext\Application\UseCase\Acceso;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Base\Shared\Domain\ValueObject\Documento;

class AccesoCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="acceso.num_documento.invalid")
     * @Assert\Choice(choices={"NIF","PAS","NIE","DID"}, message="acceso.num_documento.invalid")
     */
    private $tipoDocumento;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="acceso.num_documento.invalid")
     * @Assert\Length(min=5, max=20, minMessage="El número de documento debe tener al menos {{ limit }} caracteres", maxMessage="acceso.num_documento.invalid")
     */
    private $numDocumento;

    /**
     * @var string|null
     *
     * @Assert\IsTrue(message="acceso.acepto_politica_obligatoria")
     */
    private $aceptoPolitica;

    public function __construct(?array $data)
    {
        $this->tipoDocumento  = $data['tipoDocumento'] ?? null;
        $this->numDocumento   = $data['numDocumento'] ?? null;
        $this->aceptoPolitica = $data['aceptoPolitica'] ?? null;
    }

    public function getTipoDocumento() : ?string
    {
        return $this->tipoDocumento;
    }

    public function getNumDocumento() : ?string
    {
        return $this->numDocumento;
    }

    public function getAceptoPolitica() : ?string
    {
        return $this->aceptoPolitica;
    }

    /**
     * @Assert\Callback
     */
    public function validateDocumento(ExecutionContextInterface $context) : void
    {

        if (empty($this->tipoDocumento) || empty($this->numDocumento)) 
        {
            return;
        }

        $isValid = false;

        switch ($this->tipoDocumento) 
        {
            case 'NIF':
                $isValid = Documento::isValidNIF($this->numDocumento);
                break;
            case 'PAS':
                $isValid = Documento::isValidPasaporte($this->numDocumento);
                break;
            case 'NIE':
                $isValid = Documento::isValidNIE($this->numDocumento);
                break;
            case 'DID':
                $isValid = Documento::isValidIdentityDocument($this->numDocumento);
                break;
        }

        if (!$isValid) 
        {
            $context->buildViolation("acceso.num_documento.invalid")->atPath('numDocumento')->addViolation();
        }


    }

    public function normalize(): void
    {
        if ($this->numDocumento) {
            $this->numDocumento = strtoupper(
                str_replace([' ', '-'], '', $this->numDocumento)
            );
        }
    }
}
