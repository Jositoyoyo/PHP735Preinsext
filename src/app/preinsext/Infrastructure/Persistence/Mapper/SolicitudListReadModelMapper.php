<?php

namespace Preinsext\Infrastructure\Persistence\Mapper;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Preinsext\Application\ReadModel\SolicitudListReadModel;

class SolicitudListReadModelMapper
{
    public static function mapRowToEntity(?object $row): ?SolicitudListReadModel
    {
        if ($row === null) {
            return null;
        }

        return new SolicitudListReadModel(
            BaseMapper::nullableInt(self::value($row, 'solicitud_codnum', ['codnum'])) ?: 0,
            BaseMapper::nullableDate(self::value($row, 'solicitud_fecha_alta', ['fecha_alta', 'falta'])),
            BaseMapper::nullableDate(self::value($row, 'solicitud_fecha_modificacion', ['fecha_modificacion', 'fmodif'])),
            self::string($row, 'solicitud_referencia', ['referencia']),
            self::string($row, 'tipo_documento_codigo', ['tipodoc']),
            self::string($row, 'numero_documento', ['numdoc']),
            self::string($row, 'nombre'),
            self::string($row, 'apellidos'),
            self::string($row, 'email'),
            self::string($row, 'anyo_academico', ['any_anyaca']),
            self::string($row, 'pre_telefono'),
            self::string($row, 'telefono'),
            self::string($row, 'pre_movil'),
            self::string($row, 'movil'),
            self::string($row, 'estado_preferencia_id', ['id_estado']),
            self::string($row, 'preferencias_observaciones', ['observaciones']),
            self::string($row, 'preferencias_motivos_denegacion', ['motivos_denegacion']),
            self::string($row, 'curso_codnum'),
            self::string($row, 'curso_codalf', ['codalf']),
            self::string($row, 'curso_nombre_es', ['nomid1']),
            self::string($row, 'curso_nombre_en', ['nomid3']),
            self::string($row, 'curso_centro', ['centro']),
            BaseMapper::nullableDate(self::value($row, 'curso_fecha_inicio', ['fecha_inicio'])),
            BaseMapper::nullableDate(self::value($row, 'curso_fecha_fin', ['fecha_fin'])),
            BaseMapper::nullableInt(self::value($row, 'numero_horas', ['numhor'])),
            BaseMapper::nullableInt(self::value($row, 'numero_semanas', ['num_semanas'])),
            BaseMapper::nullableInt(self::value($row, 'mes')),
            BaseMapper::nullableInt(self::value($row, 'anio')),
            self::string($row, 'tipo_curso_codnum', ['tipo_codnum']),
            self::string($row, 'tipo_curso_nombre_es', ['nom1']),
            self::string($row, 'tipo_curso_nombre_en', ['nom3']),
            self::string($row, 'estado_nombre_es', ['desc1']),
            self::string($row, 'estado_nombre_en', ['desc3']),
            BaseMapper::nullableDate(self::value($row, 'otra_fecha_inicio', ['otra_fini'])),
            BaseMapper::nullableDate(self::value($row, 'otra_fecha_fin', ['otra_ffin'])),
            self::string($row, 'tipo_curso_codalf')
        );
    }

    /**
     * @param object[] $rows
     * @return SolicitudListReadModel[]
     */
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

    /**
     * @param string[] $fallbackColumns
     *
     * @return mixed|null
     */
    private static function value(object $row, string $column, array $fallbackColumns = [])
    {
        $value = BaseMapper::value($row, $column);

        if ($value !== null) {
            return $value;
        }

        foreach ($fallbackColumns as $fallbackColumn) {
            $value = BaseMapper::value($row, $fallbackColumn);
            if ($value !== null) {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param string[] $fallbackColumns
     */
    private static function string(object $row, string $column, array $fallbackColumns = []): ?string
    {
        return BaseMapper::nullableTrimmedString(self::value($row, $column, $fallbackColumns));
    }
}
