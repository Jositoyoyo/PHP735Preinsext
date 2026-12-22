<?php

namespace Preinsext\Application\Service\PeriodoAcademico;

use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;
use Preinsext\Application\ReadModel\PeriodoReadModel;

class PeriodoAcademicoAvailabilityService implements IPeriodoAcademicoAvailabilityService
{
    /** @var PeriodoAcademicoRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoAcademicoRepositoryInterface $periodos)
    {
        $this->periodos = $periodos;
    }

    public function canCreateNewSolicitudes(): bool
    {
        return $this->findAvailablePeriod() !== null;
    }

    public function findAvailablePeriod(): ?PeriodoReadModel
    {
        $periodo = $this->periodos->findOpen();
        if ($periodo === null || $this->isExpired($periodo->getFechaHasta())) {
            return null;
        }
        return $periodo;
    }

    private function isExpired(\DateTimeInterface $date): bool
    {
        $expirationDate = new \DateTimeImmutable($date->format('Y-m-d'));
        $today = new \DateTimeImmutable('today');
        return $expirationDate < $today;
    }
}
