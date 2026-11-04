<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Periodo;

use Backoffice\Application\ReadModel\Periodo\PeriodoListItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class PeriodoListItemMapper
{
    public static function mapRow(?object $row): ?PeriodoListItemReadModel
    {
        if (!$row) {
            return null;
        }

        return new PeriodoListItemReadModel(
            (string) BaseMapper::value($row, 'codnum'),
            BaseMapper::string($row, 'descperiodo'),
            BaseMapper::date($row, 'datdesde'),
            BaseMapper::date($row, 'dathasta'),
            BaseMapper::string($row, 'any_anyaca'),
            BaseMapper::spanishFlag($row, 'flgabierto')
        );
    }

    /**
     * @return PeriodoListItemReadModel[]
     */
    public static function mapRows(array $rows = []): array
    {
        $items = [];
        foreach ($rows as $row) {
            $item = self::mapRow($row);
            if ($item !== null) {
                $items[] = $item;
            }
        }

        return $items;
    }
}
