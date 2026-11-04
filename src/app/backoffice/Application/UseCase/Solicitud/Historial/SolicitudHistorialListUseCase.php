<?php

namespace Backoffice\Application\UseCase\Solicitud\Historial;

use Backoffice\Domain\Repository\Solicitud\SolicitudHistorialRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SolicitudHistorialListUseCase
{

    /** @var SolicitudHistorialRepositoryInterface */
    private $solicitudHistorialRepository;

    public function __construct(SolicitudHistorialRepositoryInterface $solicitudHistorialRepository)
    {
        $this->solicitudHistorialRepository = $solicitudHistorialRepository;
    }

    public function execute(string $codnum): Result
    {
        $historial = $this->solicitudHistorialRepository->findBySolicitud($codnum);
        return Result::ok($historial);
    }
}
