<?php

namespace Backoffice\Application\UseCase\Recibo\Listing;

use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Service\Recibo\SolicitudReciboEligibility;
use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;
use Base\Shared\Application\Result\Result;

class ReciboListUseCase
{
    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudes;
    /** @var ReciboMatriculaRepositoryInterface */
    private $receipts;
    /** @var SolicitudReciboEligibility */
    private $eligibility;

    public function __construct(SolicitudDetailRepositoryInterface $solicitudes, ReciboMatriculaRepositoryInterface $receipts, SolicitudReciboEligibility $eligibility)
    {
        $this->solicitudes = $solicitudes;
        $this->receipts = $receipts;
        $this->eligibility = $eligibility;
    }

    public function execute(string $solicitudId): Result
    {

        if (!$solicitud = $this->solicitudes->findByCodnum($solicitudId)) 
        {
            return Result::notFound('app.solicitudes.recibos.messages.not_found');
        }

        if (!$this->eligibility->isEligible($solicitud->getEstadoPreferenciaId())) 
        {
            return Result::invalid('app.solicitudes.recibos.messages.not_eligible');
        }

        $year = $solicitud->getAnyoAcademico();
        $course = $solicitud->getCursoCodalf() ?? '';
        $documentNumber = $solicitud->getNumeroDocumento();

        if(!$recibos = $this->receipts->findByAcademicYearCourseAndDocument($year, $course, $documentNumber))
        {
            return Result::error('app.solicitudes.recibos.messages.unavailable');
        }

        return Result::ok([
            'solicitud' => $solicitud,
            'recibos'   => $recibos,
        ]);
    }
}
