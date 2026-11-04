<?php

namespace Preinsext\Application\Service\Solicitud;

use Base\Shared\Contract\FileSystem\FileStorageInterface;
use Preinsext\Application\Abstractions\Solicitud\ISolicitudDocumentacionService;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SolicitudDocumentacionService implements ISolicitudDocumentacionService
{
    
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var DocumentacionRepositoryInterface */
    private $documentacionRepository;
    /** @var SolicitudesDocumentacionRepositoryInterface */
    private $solicitudesDocumentacionRepository;
    /** @var FileStorageInterface */
    private $fileStorage;

    public function __construct(
        SolicitudRepositoryInterface $solicitudRepository, 
        DocumentacionRepositoryInterface $documentacionRepository, 
        SolicitudesDocumentacionRepositoryInterface $solicitudesDocumentacionRepository,
        FileStorageInterface $fileStorage) 
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->documentacionRepository = $documentacionRepository;
        $this->solicitudesDocumentacionRepository = $solicitudesDocumentacionRepository;
        $this->fileStorage = $fileStorage;
    }

    public function actualizarSolicitud(Solicitud $solicitud): void
    {
        $this->solicitudRepository->actualizarSolicitud($solicitud);
    }

    public function gestionarDocumentacion(Solicitud $solicitud, SolicitudDocumentacionCommand $command): void
    {
        $this->gestionarDocumento(
            $solicitud,
            'doc_dni',
            $command->getDocDni(),
            $command->getDocDniAction(),
            $command->getTmpUploadDir()
        );

        $this->gestionarDocumento(
            $solicitud,
            'doc_autorizacion',
            $command->getDocAutorizacion(),
            $command->getDocAutAction(),
            $command->getTmpUploadDir()
        );
    }

    private function gestionarDocumento(Solicitud $solicitud, string $codalf, ?UploadedFile $file, ?string $action, string $tmpUploadDir): void 
    {

        $existente = $this->solicitudesDocumentacionRepository->findOneDocumentacionBySolCodnumAndCodalf(
            $solicitud->getCodnum(),
            $codalf
        );

        if ($this->isDeleteAction($action)) 
        {
            if ($existente !== null) 
            {
                $this->deleteStoredFile($existente);
                $this->solicitudesDocumentacionRepository->borrarDocumentacion($existente);
            }
            return;
        }

        if ($file === null) 
        {
            return;
        }

        $tipoDocumento = $this->documentacionRepository->findOneDocumentacionByCodalf($codalf);
        if ($tipoDocumento === null && $existente === null) 
        {
            return;
        }

        if ($existente !== null) 
        {
            $this->deleteStoredFile($existente);
        }

        $fileName   = $this->buildFileName($solicitud, $codalf);
        $storedFile = $this->fileStorage->save($file, $fileName, $tmpUploadDir);
        $docCodnum  = $existente !== null ? $existente->getDocCodnum() : $tipoDocumento->getDocCodnum();

        $documentacion = Documentacion::nuevo(
            $solicitud->getCodnum(),
            $docCodnum,
            $storedFile->getOriginalName(),
            $storedFile->getExtension(),
            $storedFile->getFinalName(),
            $storedFile->getUploadDir(),
            $storedFile->getFullPath()
        );

        if ($existente !== null) 
        {
            $this->solicitudesDocumentacionRepository->actualizarDocumentacion($documentacion);
            return;
        }

        $this->solicitudesDocumentacionRepository->insertarDocumentacion($documentacion);
    }

    private function isDeleteAction(?string $action): bool
    {
        return in_array(strtolower((string) $action), ['eliminar', 'delete', 'borrar', 'remove'], true);
    }

    private function deleteStoredFile(Documentacion $documentacion): void
    {
        if ($fullPath = $documentacion->getFullPath()) 
        {
            $this->fileStorage->delete($fullPath);
        }
    }

    private function buildFileName(Solicitud $solicitud, string $codalf): string
    {
        return (string) $solicitud->getCodnum() . '_' . $codalf . '_' . date('YmdHis');
    }
}
