<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;

interface UxxiTasaQueryRepositoryInterface
{
    /** @return UxxiTasaRowReadModel[] */
    public function findByAcademicYearAndCourse(string $any_anyaca, string $pla_codalf): array;
}
