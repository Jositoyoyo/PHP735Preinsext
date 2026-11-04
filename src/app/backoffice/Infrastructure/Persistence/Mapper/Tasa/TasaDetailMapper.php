<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Tasa;

use Backoffice\Application\ReadModel\Tasa\TasaDetailReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class TasaDetailMapper
{
    public static function mapRow(?object $row): ?TasaDetailReadModel
    {
        if ($row === null) {
            return null;
        }

        return new TasaDetailReadModel(
            BaseMapper::string($row, 'codnum'),
            BaseMapper::nullableTrimmedString($row, 'uxxi_id'),
            BaseMapper::string($row, 'curso_codigo'),
            BaseMapper::string($row, 'anyo_academico'),
            BaseMapper::string($row, 'descripcion'),
            BaseMapper::nullableTrimmedString($row, 'descripcion_ingles'),
            BaseMapper::string($row, 'importe'),
            BaseMapper::string($row, 'origen'),
            BaseMapper::nullableTrimmedString($row, 'fecha_importacion'),
            BaseMapper::string($row, 'fecha_creacion'),
            BaseMapper::string($row, 'fecha_actualizacion'),
            BaseMapper::nullableTrimmedString($row, 'concepto_presupuesto'),
            BaseMapper::nullableTrimmedString($row, 'ambito_presupuesto')
        );
    }
}
