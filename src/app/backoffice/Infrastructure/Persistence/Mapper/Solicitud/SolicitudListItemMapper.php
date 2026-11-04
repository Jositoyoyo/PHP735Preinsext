<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Solicitud;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Backoffice\Application\ReadModel\Solicitud\SolicitudListItemReadModel;

class SolicitudListItemMapper
{
    public static function mapRowToEntity(?object $row): ?SolicitudListItemReadModel
    {
        if (!$row) {
            return null;
        }

        return new SolicitudListItemReadModel(
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'solicitud_codnum')) ?: '0',
            BaseMapper::nullableDate(BaseMapper::value($row, 'solicitud_fecha_alta')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'solicitud_fecha_modificacion')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'solicitud_referencia')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipo_documento_codigo')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'numero_documento')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'nombre')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'apellidos')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'email')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'anyo_academico')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'pre_telefono')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'telefono')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'pre_movil')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'movil')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_preferencia_id')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'preferencias_observaciones')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'preferencias_motivos_denegacion')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_codalf')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_nombre_es')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_nombre_en')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_centro')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'curso_fecha_inicio')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'curso_fecha_fin')),
            BaseMapper::nullableInt(BaseMapper::value($row, 'numero_horas')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'numero_semanas')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'anio')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipo_curso_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipo_curso_nombre_es')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipo_curso_nombre_en')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_nombre_es')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'estado_nombre_en')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'otra_fecha_inicio')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'otra_fecha_fin'))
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
