<?php

namespace Backoffice\Domain\Repository\Uxxi;

interface UxxiRepositoryInterface
{
    public function findByAnyAnyaca(string $any_anyaca): array;

    public function findByYearAndCode(string $year, ?string $code): array;

    public function findByAnyAnyacaAndFechaInicioBetween(
        string $any_anyaca,
        \DateTimeInterface $fechaDesde,
        \DateTimeInterface $fechaHasta
    ): array;
}
