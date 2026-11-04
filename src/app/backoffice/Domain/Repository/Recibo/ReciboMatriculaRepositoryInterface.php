<?php

namespace Backoffice\Domain\Repository\Recibo;

interface ReciboMatriculaRepositoryInterface
{
    public function findByAcademicYearCourseAndDocument(string $academicYear, string $courseCode, string $studentDocument): array;
    public function hasAnyByAcademicYearCourseAndDocument(string $academicYear, string $courseCode, string $studentDocument): bool;
    public function findByAcademicYearAndDocument(string $academicYear, string $studentDocument): array;
}
