<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudCsvExportReadModel;
use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Application\UseCase\Solicitud\ExportCsv\SolicitudExportCsvUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudCsvExportController extends BaseController
{
    
    /** @var SolicitudExportCsvUseCase */
    private $exportSolicitudesCsvUseCase;

    public function __construct(SolicitudExportCsvUseCase $exportSolicitudesCsvUseCase)
    {
        $this->exportSolicitudesCsvUseCase = $exportSolicitudesCsvUseCase;
    }

    public function __invoke(Request $request): Response
    {

        if(!$any_anyaca = $this->getSessionService()->getSelectedPeriodoAnyoAcademico())
        {
            $this->flashBag('danger', 'error.anyaca_required');
            return $this->redirect('backoffice/panel');
        }

        $filter = SolicitudListCriteria::fromArray($request->query->all(), $any_anyaca);
        $result = $this->exportSolicitudesCsvUseCase->execute($filter);

        /** @var SolicitudCsvExportReadModel $export */
        $export = $result->getData();

        return new Response($export->getContent(), Response::HTTP_OK, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $export->getFilename() . '"',
        ]);
    }
}
