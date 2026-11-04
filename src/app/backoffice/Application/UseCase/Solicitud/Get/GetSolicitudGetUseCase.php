<?php

namespace Backoffice\Application\UseCase\Solicitud\Get;

use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailViewDataReadModel;
use Backoffice\Domain\Repository\Solicitud\SolicitudesDocumentacionRepositoryInterface;
use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;
use Base\Shared\Application\Result\Result;

class GetSolicitudGetUseCase
{

    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudesDetalles;
    /** @var SolicitudesDocumentacionRepositoryInterface */
    private $documentacionRepository;
    /** @var ReciboMatriculaRepositoryInterface */
    private $receipts;

    public function __construct(
        SolicitudDetailRepositoryInterface $solicitudesDetalles, 
        SolicitudesDocumentacionRepositoryInterface $documentacionRepository,
        ReciboMatriculaRepositoryInterface $receipts
    )
    {
        $this->solicitudesDetalles = $solicitudesDetalles;
        $this->documentacionRepository = $documentacionRepository;
        $this->receipts = $receipts;
    }

    public function execute(string $codnum): Result
    {
        
        if (!$solicitud = $this->solicitudesDetalles->findByCodnum($codnum)) 
        {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }

        $documentos = $this->documentacionRepository->findBySolicitud($codnum);

        $anyAnyaca = $solicitud->getAnyoAcademico();
        $plaCodalf = $solicitud->getCursoCodalf() ?? '';
        $dniPrs    = $solicitud->getNumeroDocumento();

        $hasRecibos = $this->receipts->hasAnyByAcademicYearCourseAndDocument(
            $anyAnyaca,
            $plaCodalf,
            $dniPrs
        );

        return Result::ok(
            new SolicitudDetailViewDataReadModel(
                $solicitud, $documentos, $hasRecibos
            )
        );
    }
}
