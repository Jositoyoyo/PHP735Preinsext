<?php

namespace Preinsext\Infrastructure\Persistence\Mapper;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Preinsext\Application\ReadModel\TipoCursoReadModel;

class TipoCursoReadModelMapper
{
    public static function mapRowToEntity(?object $row): ?TipoCursoReadModel
    {
        if($row)
        {
            return TipoCursoReadModel::create(
                BaseMapper::value($row, 'codnum'),
                BaseMapper::value($row, 'nombre'),
                BaseMapper::value($row, 'descripcion'),
                BaseMapper::value($row, 'activo'),
                BaseMapper::value($row, 'tipo_codalf'),
                BaseMapper::value($row, 'any_anyaca')
            );
        }
        return null;
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $tipoCursos = [];
        foreach ($rows as $row) $tipoCursos[] = self::mapRowToEntity($row);
        return $tipoCursos;
    }

}
