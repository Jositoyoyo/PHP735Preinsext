<?php

namespace Backoffice\Application\UseCase\Solicitud\Delete;

use Backoffice\Application\Service\Solicitud\SolicitudDocumentDirectoryRemover;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudesDocumentacionRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SolicitudDeleteUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudesRepository;

    /** @var SolicitudesDocumentacionRepositoryInterface */
    private $documentosRepository;

    /** @var SolicitudDocumentDirectoryRemover */
    private $directoryRemover;

    public function __construct(SolicitudRepositoryInterface $solicitudesRepository, SolicitudesDocumentacionRepositoryInterface $documentosRepository, SolicitudDocumentDirectoryRemover $directoryRemover)
    {
        $this->solicitudesRepository = $solicitudesRepository;
        $this->documentosRepository = $documentosRepository;
        $this->directoryRemover = $directoryRemover;
    }

    public function execute(string $codnum): Result
    {

        if (!$this->solicitudesRepository->findByCodnum($codnum)) 
        {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }

        $documentacion = $this->documentosRepository->findBySolicitud($codnum);
        foreach($documentacion as $documento)
        {
            $uploadDir = $documento->getUploadDir();
            $this->directoryRemover->remove($uploadDir);
        }

        $this->solicitudesRepository->delete($codnum);

        return Result::ok(null, 'app.solicitudes.form.messages.deleted');
        
    }
}
