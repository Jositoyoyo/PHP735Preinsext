<?php

namespace Preinsext\Application\UseCase\Solicitud\Documentacion;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SolicitudDocumentacionCommand
{

    /** @var string */
    private $codnum;
    /** @var string */
    private $tmp_upload_dir;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="documentos.metodo_pago_obligatorio")
     */
    private $metodo_pago;
    /** @var UploadedFile|null */
    private $doc_dni;
    /** @var UploadedFile|null */
    private $doc_autorizacion;

    /** @var string|null */
    private $doc_dni_action;
    /** @var string|null */
    private $doc_aut_action;

    public function __construct(string $codnum, string $tmp_upload_dir, array $data  = [], array $files = []) 
    {
        $this->codnum           = $codnum;
        $this->tmp_upload_dir   = $tmp_upload_dir;
        $this->metodo_pago      = $data['metodo_pago'] ?? null;
        $this->doc_dni_action   = $data['doc_dni_action'] ?? null;
        $this->doc_aut_action   = $data['doc_autorizacion_action'] ?? null;
        $this->doc_dni          = $files['doc_dni'] ?? null;
        $this->doc_autorizacion = $files['doc_autorizacion'] ?? null;
    }

    public function getCodnum() : ?string
    {
        return $this->codnum;
    }

    public function getTmpUploadDir() : ?string
    {
        return $this->tmp_upload_dir;
    }

    public function getMetodoPago() : ?string
    {
        return $this->metodo_pago;
    }

    public function getDocDni() : ?UploadedFile
    {
        return $this->doc_dni;
    }

    public function getDocAutorizacion() : ?UploadedFile
    {
        return $this->doc_autorizacion;
    }

    public function getDocDniAction() : ?string
    {
        return $this->doc_dni_action;
    }

    public function getDocAutAction() : ?string
    {
        return $this->doc_aut_action;
    }

    /**
     * @Assert\Callback
     */
    public function validateDocumento(ExecutionContextInterface $context): void
    {
        if ($this->doc_dni) 
        {
            $this->validateFile($this->doc_dni, 'doc_dni', $context);
        }

        if ($this->doc_autorizacion) 
        {
            $this->validateFile($this->doc_autorizacion, 'doc_autorizacion', $context);
        }
    }

    private function validateFile(UploadedFile $file, string $fieldName, ExecutionContextInterface $context): void
    {
        if (!$file->isValid()) {
            $context->buildViolation('app.validation.archivo_no_valido')
                ->setParameter('%campo%', $fieldName)
                ->atPath($fieldName)
                ->addViolation();
        }
    }
}
