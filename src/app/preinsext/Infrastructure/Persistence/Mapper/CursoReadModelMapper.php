<?php

namespace Preinsext\Infrastructure\Persistence\Mapper;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Preinsext\Application\ReadModel\CursoReadModel;

class CursoReadModelMapper
{
    public static function mapRowToEntity(?object $row): ?CursoReadModel
    {
        if($row)
        {
            return CursoReadModel::create(
                BaseMapper::value($row, 'codnum'),
                BaseMapper::value($row, 'codalf'),
                BaseMapper::value($row, 'nombre'),
                BaseMapper::value($row, 'descripcion'),
                BaseMapper::value($row, 'centro'),
                BaseMapper::value($row, 'any_anyaca'),
                BaseMapper::value($row, 'tipo_codalf'),
                BaseMapper::value($row, 'fecha_inicio'),
                BaseMapper::value($row, 'fecha_fin'),
                BaseMapper::value($row, 'numhor'),
                BaseMapper::nullableInt(BaseMapper::value($row, 'num_semanas')),
                BaseMapper::nullableInt(BaseMapper::value($row, 'mes')),
                BaseMapper::nullableInt(BaseMapper::value($row, 'anio')),
                BaseMapper::value($row, 'semana')
            );
        }
        return null;
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $usuarios = [];
        foreach ($rows as $row) $usuarios[] = self::mapRowToEntity($row);
        return $usuarios;
    }

}
