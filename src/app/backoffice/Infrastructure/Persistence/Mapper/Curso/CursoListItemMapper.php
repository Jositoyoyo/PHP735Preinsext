<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Curso;

use Backoffice\Application\ReadModel\Curso\CursoListItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class CursoListItemMapper
{
    public static function mapRow(?object $row): ?CursoListItemReadModel
    {
        if ($row === null) {
            return null;
        }

        return new CursoListItemReadModel(
            BaseMapper::nullableString(BaseMapper::value($row, 'codnum')),
            BaseMapper::nullableString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomes')),
            BaseMapper::nullableString(BaseMapper::value($row, 'tipo_codalf')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'num_semanas')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes')),
            BaseMapper::nullableString(BaseMapper::value($row, 'fecha_inicio')),
            BaseMapper::nullableString(BaseMapper::value($row, 'fecha_fin')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'activo')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'semana_desces')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'semana_descen')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes_desces')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes_descen')),
            BaseMapper::nullableString(BaseMapper::value($row, 'fecha_inicio_iso')),
            BaseMapper::nullableString(BaseMapper::value($row, 'fecha_fin_iso'))
        );
    }

    /**
     * @return CursoListItemReadModel[]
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
