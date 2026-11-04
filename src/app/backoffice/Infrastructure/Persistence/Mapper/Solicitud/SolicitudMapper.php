<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Solicitud;

use Backoffice\Domain\Entity\Solicitud\Solicitud;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class SolicitudMapper
{
    public static function mapRowToEntity(?object $row): ?Solicitud
    {
        if (!$row) {
            return null;
        }

        return new Solicitud(
            BaseMapper::value($row, 'codnum'),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'referencia')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'falta')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'fmodif')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipodoc')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'numdoc')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'nombre')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'apellidos')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'email')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'any_anyaca')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipo_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'curso_codalf')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'id_estado')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'sexo')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'datnacto')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'pai_nacional')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'ocupacion')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'pai_dom')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'domdom')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'prvdom')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'cpodom')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'pre_telefono')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'telefono')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'pre_movil')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'movil')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'nivel_espanol')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'justi_estudio')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tiempo_estudio')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'como_conoce')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'aloj_check')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'aloj_tipo')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'aloj_fini')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'aloj_ffin')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'aloj_familia')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'aloj_no_check')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'metodo_pago')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'otra_fecha')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'otra_fini')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'otra_ffin')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'acepto_condiciones')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'consiento_imagen')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'idioma_formulario')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'observaciones')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'motivos_denegacion'))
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
