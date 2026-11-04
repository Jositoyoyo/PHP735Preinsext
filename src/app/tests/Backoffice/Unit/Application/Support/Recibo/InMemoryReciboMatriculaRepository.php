<?php

namespace Tests\Backoffice\Unit\Application\Support\Recibo;

use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;

class InMemoryReciboMatriculaRepository implements ReciboMatriculaRepositoryInterface
{
    /** @var array */
    private $receipts;
    /** @var \Throwable|null */
    private $failure;

    public function __construct(array $receipts = [], ?\Throwable $failure = null)
    {
        $this->receipts = $receipts;
        $this->failure = $failure;
    }

    public function findByAcademicYearCourseAndDocument(string $academicYear, string $courseCode, string $studentDocument): array
    {
        if ($this->failure !== null) {
            throw $this->failure;
        }
        return $this->receipts;
    }

    public function hasAnyByAcademicYearCourseAndDocument(string $academicYear, string $courseCode, string $studentDocument): bool
    {
        return $this->findByAcademicYearCourseAndDocument($academicYear, $courseCode, $studentDocument) !== [];
    }

    public function findByAcademicYearAndDocument(string $academicYear, string $studentDocument): array
    {
        if ($this->failure !== null) {
            throw $this->failure;
        }
        return $this->receipts;
    }
}
