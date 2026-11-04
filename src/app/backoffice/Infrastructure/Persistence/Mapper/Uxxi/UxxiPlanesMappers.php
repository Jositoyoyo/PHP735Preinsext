<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Uxxi;

use Backoffice\Application\ReadModel\Plan\PlanReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class UxxiPlanesMappers
{
    public static function mapRowToEntity(?object $row): ?PlanReadModel
    {
        if ($row) {
            return PlanReadModel::create(
                BaseMapper::value($row, 'codalf'),
                BaseMapper::value($row, 'ste_codalf'),
                BaseMapper::value($row, 'nomid1'),
                BaseMapper::value($row, 'nomid3'),
                BaseMapper::value($row, 'gra_codnum'),
                BaseMapper::value($row, 'centro'),
                BaseMapper::value($row, 'centro_nom'),
                BaseMapper::value($row, 'any_anyaca'),
                BaseMapper::value($row, 'tipo_codalf'),
                BaseMapper::value($row, 'tipocurso'),
                BaseMapper::value($row, 'fecha_inicio'), 
                BaseMapper::value($row, 'fecha_fin'),
                BaseMapper::value($row, 'numhor'),
                BaseMapper::value($row, 'descripcion'),
                BaseMapper::value($row, 'descripcion_corta')
            );
        }

        return null;
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $planes = [];
        foreach ($rows as $row) {
            $planes[] = self::mapRowToEntity($row);
        }

        return $planes;
    }
}
