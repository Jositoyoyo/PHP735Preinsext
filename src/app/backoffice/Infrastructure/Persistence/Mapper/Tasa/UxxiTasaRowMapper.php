<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Tasa;

use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class UxxiTasaRowMapper
{
    /** @return UxxiTasaRowReadModel[] */
    public static function mapRows(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            $items[] = new UxxiTasaRowReadModel(
                BaseMapper::string($row, 'codnum'),
                BaseMapper::string($row, 'pla_codalf'),
                BaseMapper::string($row, 'desid1'),
                BaseMapper::nullableTrimmedString($row, 'desid3'),
                BaseMapper::string($row, 'impeco'),
                BaseMapper::string($row, 'ace_codnum'),
                BaseMapper::string($row, 'cim_tipcim'),
                BaseMapper::string($row, 'cim_codnum'),
                BaseMapper::string($row, 'any_anyaca')
            );
        }

        return $items;
    }
}
