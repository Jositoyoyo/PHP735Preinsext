<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\SolicitudHistorial;

use Backoffice\Application\ReadModel\Solicitud\SolicitudHistorialItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class SolicitudHistorialItemMapper
{
    public static function mapRowToEntity(?object $row): ?SolicitudHistorialItemReadModel
    {
        if (!$row) {
            return null;
        }

        return new SolicitudHistorialItemReadModel(
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'sol_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_anterior')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_anterior_nombre')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_nuevo')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_nuevo_nombre')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'usuario')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'observaciones')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'fecha')) ?: BaseMapper::nullableDate(BaseMapper::value($row, 'falta'))
        );
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $solicitudes = [];
        foreach ($rows as $row) {
            $solicitud = self::mapRowToEntity($row);
            if ($solicitud !== null) {
                $solicitudes[] = $solicitud;
            }
        }

        return $solicitudes;
    }
}
