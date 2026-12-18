<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa;

use Backoffice\Application\Abstractions\Persistence\Tasa\UxxiTasaQueryRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\UxxiTasaRowMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiTasas;

class OracleUxxiTasaQueryRepository implements UxxiTasaQueryRepositoryInterface
{
    
    /** @var PrextUxxiTasas */ 
    private $database;

    public function __construct(PrextUxxiTasas $database)
    {
        $this->database = $database;
    }
    public function findByAcademicYearAndCourse(string $any_anyaca, string $pla_codalf): array
    {
        return UxxiTasaRowMapper::mapRows(
            $this->database->findByAcademicYearAndCourse($any_anyaca, $pla_codalf)
        );
    }

    public function findPage(string $year, string $course, int $page, int $limit, string $sort, string $direction): array
    {
        $result = $this->database->findPage($year, $course, $page, $limit, $sort, $direction);
        return ['rows' => UxxiTasaRowMapper::mapRows($result['rows']), 'total' => $result['total']];
    }
}
