<?php

namespace Preinsext\Application\Service\PeriodoAcademico;

use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;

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
        $periodo = $this->periodos->findLatest();
        if ($periodo === null) {
            return false;
        }

        if (strtoupper(trim($periodo->isAbierto())) !== 'S') {
            return false;
        }

        return !$this->isExpired($periodo->getFechaHasta());
    }

    private function isExpired(\DateTimeInterface $date): bool
    {
        $expirationDate = new \DateTimeImmutable($date->format('Y-m-d'));
        $today = new \DateTimeImmutable('today');
        return $expirationDate < $today;
    }
}
