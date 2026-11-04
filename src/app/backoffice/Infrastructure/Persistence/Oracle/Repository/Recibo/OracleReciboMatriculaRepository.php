<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Recibo;

use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Recibo\ReciboMatriculaMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiRecibos;

class OracleReciboMatriculaRepository implements ReciboMatriculaRepositoryInterface
{
    /** @var PrextUxxiRecibos */
    private $database;

    public function __construct(PrextUxxiRecibos $database)
    {
        $this->database = $database;
    }

    public function findByAcademicYearCourseAndDocument(string $academicYear, string $courseCode, string $studentDocument): array
    {
        return ReciboMatriculaMapper::mapRowsToEntity(
            $this->database->findByAcademicYearCourseAndDni($academicYear, $courseCode, $studentDocument)
        );
    }

    public function hasAnyByAcademicYearCourseAndDocument(string $academicYear, string $courseCode, string $studentDocument): bool
    {
        return $this->database->existsByAcademicYearCourseAndDni($academicYear, $courseCode, $studentDocument);
    }

    public function findByAcademicYearAndDocument(string $academicYear, string $studentDocument): array
    {
        return ReciboMatriculaMapper::mapRowsToEntity(
            $this->database->findByAcademicYeaAndDni($academicYear, $studentDocument)
        );
    }
}