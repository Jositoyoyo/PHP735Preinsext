<?php

namespace Backoffice\Application\UseCase\Solicitud\Listing;

use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudListRepositoryInterface;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Application\ReadModel\Solicitud\SolicitudListViewDataReadModel;
use Base\Shared\Application\Result\Result;

class SolicitudListUseCase
{
    
    /** @var SolicitudListRepositoryInterface */
    private $solicitudesCursos;

    public function __construct(SolicitudListRepositoryInterface $solicitudesCursos)
    {
        $this->solicitudesCursos = $solicitudesCursos;
    }

    public function execute(SolicitudListCriteria $filter): Result
    {
        $solicitudes = $this->solicitudesCursos->findByFilter($filter);
        $total = $this->solicitudesCursos->countByFilter($filter);
        return Result::ok(
            new SolicitudListViewDataReadModel($solicitudes, $total)
        );
    }
}
