<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa;

use Backoffice\Application\Abstractions\Persistence\Tasa\TasaFormChoicesRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasaFormChoices;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class OracleTasaFormChoicesRepository implements TasaFormChoicesRepositoryInterface
{
    /** @var PrextTasaFormChoices */
    private $choices;

    public function __construct(PrextTasaFormChoices $choices)
    {
        $this->choices = $choices;
    }

    public function findCourseCodes(): array
    {
        $choices = [];
        foreach ($this->choices->findCourseCodes() as $row) {
            $code = trim((string) BaseMapper::value($row, 'codalf'));
            $name = trim((string) BaseMapper::value($row, 'nomes'));
            if ($code !== '') {
                $label = $name !== '' ? $code . ' — ' . $name : $code;
                $choices[$label] = $code;
            }
        }
        return $choices;
    }

    public function findAcademicYears(): array
    {
        return $this->values($this->choices->findAcademicYears(), 'any_anyaca');
    }

    private function values(array $rows, string $field): array
    {
        $values = [];
        foreach ($rows as $row) {
            $value = trim((string) BaseMapper::value($row, $field));
            if ($value !== '' && !in_array($value, $values, true)) {
                $values[] = $value;
            }
        }
        return $values;
    }
}
