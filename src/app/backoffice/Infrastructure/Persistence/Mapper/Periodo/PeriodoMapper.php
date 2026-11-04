<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class PeriodoMapper
{
    public static function mapRowToEntity(?object $row): ?Periodo
    {
        if (!$row) {
            return null;
        }

        return new Periodo(
            BaseMapper::value($row, 'codnum'),
            BaseMapper::string($row, 'descperiodo'),
            BaseMapper::date($row, 'datdesde'),
            BaseMapper::date($row, 'dathasta'),
            BaseMapper::string($row, 'any_anyaca'),
            BaseMapper::spanishFlag($row, 'flgabierto')
        );
    }

    /**
     * @return Periodo[]
     */
    public static function mapRowsToEntity(array $rows = []): array
    {
        $periodos = [];
        foreach ($rows as $row) {
            $periodo = self::mapRowToEntity($row);
            if ($periodo !== null) {
                $periodos[] = $periodo;
            }
        }

        return $periodos;
    }
}
