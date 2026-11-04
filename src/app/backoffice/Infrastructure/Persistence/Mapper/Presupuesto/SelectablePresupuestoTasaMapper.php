<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Presupuesto;

use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class SelectablePresupuestoTasaMapper
{
    /** @return SelectablePresupuestoTasaReadModel[] */
    public static function mapRows(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            $items[] = new SelectablePresupuestoTasaReadModel(
                BaseMapper::string($row, 'codnum'),
                BaseMapper::string($row, 'concepto_presupuesto'),
                BaseMapper::string($row, 'descripcion'),
                BaseMapper::string($row, 'importe')
            );
        }

        return $items;
    }
}
