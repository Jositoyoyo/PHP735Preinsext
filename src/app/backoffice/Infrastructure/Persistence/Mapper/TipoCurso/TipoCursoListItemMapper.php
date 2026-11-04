<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\TipoCurso;

use Backoffice\Application\ReadModel\TipoCurso\TipoCursoListItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class TipoCursoListItemMapper
{
    public static function mapRow(?object $row): ?TipoCursoListItemReadModel
    {
        if ($row === null) {
            return null;
        }

        return new TipoCursoListItemReadModel(
            BaseMapper::nullableString(BaseMapper::value($row, 'codnum')),
            BaseMapper::nullableString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomes')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomen')),
            BaseMapper::nullableString(BaseMapper::value($row, 'desces')),
            BaseMapper::nullableString(BaseMapper::value($row, 'descen')),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'activo')),
            BaseMapper::nullableString(BaseMapper::value($row, 'tipo_codalf'))
        );
    }

    /**
     * @return TipoCursoListItemReadModel[]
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
