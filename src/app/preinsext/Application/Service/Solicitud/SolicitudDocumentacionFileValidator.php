<?php

namespace Preinsext\Application\Service\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SolicitudDocumentacionFileValidator
{

    /** @var DocumentacionRepositoryInterface */
    private $documentacionRepository;

    public function __construct(DocumentacionRepositoryInterface $documentacionRepository)
    {
        $this->documentacionRepository = $documentacionRepository;
    }

    public function validate(SolicitudDocumentacionCommand $command): array
    {
        $errors = [];

        if($command->getDocDni())
        {
            $this->validateDocument(
                $command->getDocDni(),
                'doc_dni',
                'doc_dni',
                $errors
            );
        }

        if($command->getDocAutorizacion())
        {
            $this->validateDocument(
                $command->getDocAutorizacion(),
                'doc_autorizacion',
                'doc_autorizacion',
                $errors
            );
        }

        return $errors;
    }

    private function validateDocument(UploadedFile $file, string $fieldName, string $codalf, array &$errors): void
    {

        if (!$file->isValid()) 
        {
            $errors[$fieldName] = 'app.validation.archivo_no_valido';
            return;
        }

        $tipoDocumento = $this->documentacionRepository->findOneDocumentacionByCodalf($codalf);
        if (!$tipoDocumento instanceof Documentacion || !$this->hasRequiredConfiguration($tipoDocumento)) 
        {
            $errors[$fieldName] = 'app.validation.archivo_configuracion_no_encontrada';
            return;
        }

        if (!$this->isAllowedExtension($file, $tipoDocumento)) 
        {
            $errors[$fieldName] = 'app.validation.archivo_formato_no_permitido';
            return;
        }

        if (!$this->isAllowedSize($file, $tipoDocumento)) 
        {
            $errors[$fieldName] = 'app.validation.archivo_tamano_no_permitido';
        }
    }

    private function hasRequiredConfiguration(Documentacion $tipoDocumento): bool
    {
        return count($this->allowedTypes($tipoDocumento)) > 0 && $this->maxSizeBytes($tipoDocumento) > 0;
    }

    private function isAllowedExtension(UploadedFile $file, Documentacion $tipoDocumento): bool
    {

        $allowedTypes   = $this->allowedTypes($tipoDocumento);
        $fileExtensions = $this->fileExtensions($file);

        foreach ($fileExtensions as $extension) 
        {
            if (in_array($extension, $allowedTypes, true)) {
                return true;
            }
        }

        return false;
    }

    private function isAllowedSize(UploadedFile $file, Documentacion $tipoDocumento): bool
    {

        if (!$size = $file->getSize()) 
        {
            return false;
        }

        return (int) $size <= $this->maxSizeBytes($tipoDocumento);

    }

    private function allowedTypes(Documentacion $tipoDocumento): array
    {
        
        $allowedTypes = (string) $tipoDocumento->getAllowedTypes();
        $parts = preg_split('/[\s,;|]+/', strtolower($allowedTypes));
        if ($parts === false) {
            return [];
        }

        $types = [];
        foreach ($parts as $part) {
            $type = trim($part, " \t\n\r\0\x0B.");
            if ($type !== '') {
                $types[] = $type;
            }
        }

        return array_values(array_unique($types));
    }

    private function fileExtensions(UploadedFile $file): array
    {
        $extensions = [];

        $clientExtension = strtolower((string) $file->getClientOriginalExtension());
        if ($clientExtension !== '') {
            $extensions[] = $clientExtension;
        }

        $guessedExtension = strtolower((string) $file->guessExtension());
        if ($guessedExtension !== '') {
            $extensions[] = $guessedExtension;
        }

        return array_values(array_unique($extensions));
    }

    private function maxSizeBytes(Documentacion $tipoDocumento): int
    {
        $maxSizeKb = trim((string) $tipoDocumento->getCfgFileMaxsize());
        if ($maxSizeKb === '' || !is_numeric($maxSizeKb)) {
            return 0;
        }

        return (int) $maxSizeKb * 1024;
    }
}
