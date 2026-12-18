<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Uxxi;

use Backoffice\Domain\Repository\Uxxi\UxxiRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiPlanes;
use Backoffice\Infrastructure\Persistence\Mapper\Uxxi\UxxiPlanesMappers;

class OracleUxxiPlanesRepository implements UxxiRepositoryInterface
{
    /** @var PrextUxxiPlanes */
    private $planesPreins;

    public function __construct(PrextUxxiPlanes $planesPreins)
    {
        $this->planesPreins = $planesPreins;
    }

    public function findByAnyAnyaca(string $any_anyaca): array
    {
        $rows = $this->planesPreins->findByAnyAnyaca($any_anyaca);
        return UxxiPlanesMappers::mapRowsToEntity($rows);
    }

    public function findByYearAndCode(string $year, ?string $code): array
    {
        return UxxiPlanesMappers::mapRowsToEntity($this->planesPreins->findByYearAndCode($year, $code));
    }

    public function findByAnyAnyacaAndFechaInicioBetween(string $any_anyaca, \DateTimeInterface $fechaDesde, \DateTimeInterface $fechaHasta): array 
    {
        $rows = $this->planesPreins->findByAnyAnyacaAndFechaInicioBetween(
            $any_anyaca,
            $fechaDesde->format('Y-m-d'),
            $fechaHasta->format('Y-m-d')
        );

        return UxxiPlanesMappers::mapRowsToEntity($rows);
    }
}
