<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Tasa;

use Backoffice\Domain\Entity\Tasa\Tasa;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class TasaMapper
{
    public static function mapRow(?object $row): ?Tasa
    {
        if ($row === null) {
            return null;
        }

        return Tasa::reconstitute(
            BaseMapper::string($row, 'codnum'),
            BaseMapper::nullableTrimmedString($row, 'uxxi_id'),
            BaseMapper::string($row, 'curso_codigo'),
            BaseMapper::string($row, 'anyo_academico'),
            BaseMapper::string($row, 'descripcion'),
            BaseMapper::nullableTrimmedString($row, 'descripcion_ingles'),
            BaseMapper::string($row, 'importe'),
            BaseMapper::string($row, 'origen'),
            BaseMapper::nullableDate($row, 'fecha_importacion'),
            BaseMapper::date($row, 'fecha_creacion'),
            BaseMapper::date($row, 'fecha_actualizacion'),
            BaseMapper::nullableTrimmedString($row, 'concepto_presupuesto'),
            BaseMapper::nullableTrimmedString($row, 'ambito_presupuesto')
        );
    }
}
