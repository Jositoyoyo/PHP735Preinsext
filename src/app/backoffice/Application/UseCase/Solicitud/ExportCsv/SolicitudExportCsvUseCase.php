<?php

namespace Backoffice\Application\UseCase\Solicitud\ExportCsv;

use Backoffice\Application\Service\Solicitud\SolicitudCsvExporter;
use Backoffice\Application\ReadModel\Solicitud\SolicitudCsvExportReadModel;
use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudListRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SolicitudExportCsvUseCase
{

    /** @var SolicitudListRepositoryInterface */
    private $solicitudesCursos;

    /** @var SolicitudCsvExporter */
    private $csvExporter;

    public function __construct(SolicitudListRepositoryInterface $solicitudesCursos, SolicitudCsvExporter $csvExporter)
    {
        $this->solicitudesCursos = $solicitudesCursos;
        $this->csvExporter = $csvExporter;
    }

    public function execute(SolicitudListCriteria $filter): Result
    {
        $solicitudes = $this->solicitudesCursos->findByFilter($filter);
        return Result::ok(
            new SolicitudCsvExportReadModel(
                $this->csvExporter->buildFilename(),
                $this->csvExporter->buildCsv($solicitudes)
        ));
    }
}
