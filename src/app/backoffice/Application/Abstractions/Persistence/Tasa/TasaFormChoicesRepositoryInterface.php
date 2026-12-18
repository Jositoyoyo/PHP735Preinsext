<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

interface TasaFormChoicesRepositoryInterface
{
    /** @return array<string, string> Display label to course code. */
    public function findCourseCodes(): array;

    /** @return string[] */
    public function findAcademicYears(): array;
}
