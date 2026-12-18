<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;

interface UxxiTasaQueryRepositoryInterface
{
    /** @return UxxiTasaRowReadModel[] */
    public function findByAcademicYearAndCourse(string $any_anyaca, string $pla_codalf): array;

    /** @return array{rows: array, total: int} */
    public function findPage(string $year, string $course, int $page, int $limit, string $sort, string $direction): array;
}
