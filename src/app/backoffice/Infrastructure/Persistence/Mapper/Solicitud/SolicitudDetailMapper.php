<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class SolicitudDetailMapper
{
    public static function mapRowToEntity(?object $row): ?SolicitudDetailReadModel
    {
        if ($row === null) {
            return null;
        }

        return new SolicitudDetailReadModel(
            BaseMapper::nullableTrimmedString(self::value($row, 'codnum')) ?: '0',
            BaseMapper::nullableDate(self::value($row, 'fecha_alta', ['falta'])),
            BaseMapper::nullableDate(self::value($row, 'fecha_modificacion', ['fmodif'])),
            self::string($row, 'referencia'),
            self::string($row, 'tipo_documento_codigo', ['tipodoc']),
            self::string($row, 'tipo_documento_nombre_es', ['desid1']),
            self::string($row, 'tipo_documento_nombre_en', ['desid3']),
            self::string($row, 'numero_documento', ['numdoc']),
            self::string($row, 'nombre'),
            self::string($row, 'apellidos'),
            self::string($row, 'sexo_codigo', ['sexo']),
            self::string($row, 'sexo_nombre_es', ['sexdesc1']),
            self::string($row, 'sexo_nombre_en', ['sexdesc3']),
            BaseMapper::nullableDate(self::value($row, 'fecha_nacimiento', ['datnacto'])),
            self::string($row, 'pais_nacionalidad_codigo', ['pai_nacional']),
            self::string($row, 'pais_nacionalidad_nombre_es', ['nacid1']),
            self::string($row, 'pais_nacionalidad_nombre_en', ['nacid3']),
            self::string($row, 'ocupacion'),
            self::string($row, 'pais_domicilio_codigo', ['pai_dom']),
            self::string($row, 'pais_domicilio_nombre_es', ['pdonomid1']),
            self::string($row, 'pais_domicilio_nombre_en', ['pdonomid3']),
            self::string($row, 'domicilio', ['domdom']),
            self::string($row, 'provincia_texto', ['prvdom']),
            self::string($row, 'codigo_postal', ['cpodom']),
            self::string($row, 'pre_telefono'),
            self::string($row, 'telefono'),
            self::string($row, 'pre_movil'),
            self::string($row, 'movil'),
            self::string($row, 'email'),
            self::string($row, 'nivel_espanol_codigo', ['nivel_espanol']),
            self::string($row, 'nivel_espanol_nombre_es', ['desc_nivel_espanol']),
            self::string($row, 'nivel_espanol_nombre_en'),
            self::string($row, 'justi_estudio_codigo', ['justi_estudio']),
            self::string($row, 'justi_estudio_nombre_es', ['desc_justi_estudio']),
            self::string($row, 'justi_estudio_nombre_en'),
            self::string($row, 'tiempo_estudio_codigo', ['tiempo_estudio']),
            self::string($row, 'tiempo_estudio_nombre_es', ['desc_tiempo_estudio']),
            self::string($row, 'tiempo_estudio_nombre_en'),
            self::string($row, 'como_conoce_codigo', ['como_conoce']),
            self::string($row, 'como_conoce_nombre_es', ['desc_como_conoce']),
            self::string($row, 'como_conoce_nombre_en'),
            self::string($row, 'aloj_check'),
            self::string($row, 'aloj_tipo_codigo', ['aloj_tipo']),
            self::string($row, 'aloj_tipo_nombre_es', ['alodesc1']),
            self::string($row, 'aloj_tipo_nombre_en', ['lodesc3']),
            BaseMapper::nullableDate(self::value($row, 'aloj_fecha_inicio', ['aloj_fini'])),
            BaseMapper::nullableDate(self::value($row, 'aloj_fecha_fin', ['aloj_ffin'])),
            self::string($row, 'aloj_familia'),
            self::string($row, 'aloj_no_check'),
            self::string($row, 'metodo_pago_codigo', ['metodo_pago']),
            self::string($row, 'metodo_pago_nombre_es', ['pagdesc1']),
            self::string($row, 'metodo_pago_nombre_en', ['pagdesc3']),
            self::string($row, 'acepto_condiciones'),
            self::string($row, 'consiento_imagen'),
            self::string($row, 'curso_codnum'),
            self::string($row, 'curso_codalf', ['codalf']),
            self::string($row, 'curso_nombre_es', ['nomid1']),
            self::string($row, 'curso_nombre_en', ['nomid3']),
            self::string($row, 'curso_centro', ['centro']),
            self::string($row, 'curso_tipo_codalf', ['tipo_codalf']),
            BaseMapper::nullableDate(self::value($row, 'curso_fecha_inicio', ['fecha_inicio'])),
            BaseMapper::nullableDate(self::value($row, 'curso_fecha_fin', ['fecha_fin'])),
            self::string($row, 'curso_num_horas', ['numhor']),
            BaseMapper::nullableTrimmedString(self::value($row, 'curso_num_semanas', ['num_semanas'])),
            BaseMapper::nullableTrimmedString(self::value($row, 'curso_mes', ['mes'])),
            BaseMapper::nullableTrimmedString(self::value($row, 'curso_anio', ['anio'])),
            self::string($row, 'curso_activo', ['activo']),
            self::string($row, 'tipo_curso_codnum', ['tipo_codnum']),
            self::string($row, 'tipo_curso_nombre_es', ['nom1']),
            self::string($row, 'tipo_curso_nombre_en', ['nom3']),
            self::string($row, 'anyo_academico', ['any_anyaca']),
            self::string($row, 'otra_fecha'),
            BaseMapper::nullableDate(self::value($row, 'otra_fecha_inicio', ['otra_fini'])),
            BaseMapper::nullableDate(self::value($row, 'otra_fecha_fin', ['otra_ffin'])),
            self::string($row, 'idioma_formulario'),
            self::string($row, 'estado_preferencia_id', ['id_estado']),
            self::string($row, 'estado_preferencia_nombre_es', ['desc1']),
            self::string($row, 'estado_preferencia_nombre_en', ['desc3']),
            self::string($row, 'preferencias_observaciones', ['observaciones']),
            self::string($row, 'preferencias_motivos_denegacion', ['motivos_denegacion'])
        );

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
