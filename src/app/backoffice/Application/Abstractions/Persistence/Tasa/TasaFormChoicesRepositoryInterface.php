<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

interface TasaFormChoicesRepositoryInterface
{
    /** @return string[] */
    public function findCourseCodes(): array;

    /** @return string[] */
    public function findAcademicYears(): array;
}
