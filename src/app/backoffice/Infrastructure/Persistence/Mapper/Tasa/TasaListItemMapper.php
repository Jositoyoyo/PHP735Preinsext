<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Tasa;

use Backoffice\Application\ReadModel\Tasa\TasaListItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class TasaListItemMapper
{
    public static function mapRows(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            $items[] = new TasaListItemReadModel(
                BaseMapper::string($row, 'codnum'),
                BaseMapper::nullableTrimmedString($row, 'uxxi_id'),
                BaseMapper::string($row, 'curso_codigo'),
                BaseMapper::string($row, 'anyo_academico'),
                BaseMapper::string($row, 'descripcion'),
                BaseMapper::nullableTrimmedString($row, 'descripcion_ingles'),
                BaseMapper::string($row, 'importe'),
                BaseMapper::string($row, 'origen'),
                BaseMapper::nullableTrimmedString($row, 'fecha_importacion')
            );
        }

        return $items;
    }
}
