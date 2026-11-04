<?php

namespace Preinsext\Infrastructure\Persistence\Mapper;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudMapper
{
    public static function mapRowToEntity(?object $row): ?Solicitud
    {
        if ($row)
        {
            return Solicitud::create(
                BaseMapper::value($row, 'codnum'),
                BaseMapper::value($row, 'falta'),
                BaseMapper::value($row, 'fmodif'),
                BaseMapper::value($row, 'referencia'),
                BaseMapper::value($row, 'tipodoc'),
                BaseMapper::value($row, 'numdoc'),
                BaseMapper::value($row, 'nombre'),
                BaseMapper::value($row, 'apellidos'),
                BaseMapper::value($row, 'sexo'),
                BaseMapper::value($row, 'datnacto'),
                BaseMapper::value($row, 'pai_nacional'),
                BaseMapper::value($row, 'ocupacion'),
                BaseMapper::value($row, 'pai_dom'),
                BaseMapper::value($row, 'domdom'),
                BaseMapper::value($row, 'prvdom'),
                BaseMapper::value($row, 'cpodom'),
                BaseMapper::value($row, 'pre_telefono'),
                BaseMapper::value($row, 'telefono'),
                BaseMapper::value($row, 'pre_movil'),
                BaseMapper::value($row, 'movil'),
                BaseMapper::value($row, 'email'),
                BaseMapper::value($row, 'nivel_espanol'),
                BaseMapper::value($row, 'justi_estudio'),
                BaseMapper::value($row, 'tiempo_estudio'),
                BaseMapper::value($row, 'como_conoce'),
                BaseMapper::value($row, 'aloj_check'),
                BaseMapper::value($row, 'aloj_tipo'),
                BaseMapper::value($row, 'aloj_fini'),
                BaseMapper::value($row, 'aloj_ffin'),
                BaseMapper::value($row, 'aloj_familia'),
                BaseMapper::value($row, 'aloj_no_check'),
                BaseMapper::value($row, 'metodo_pago'),
                BaseMapper::value($row, 'acepto_condiciones'),
                BaseMapper::value($row, 'consiento_imagen'),
                BaseMapper::value($row, 'tipo_codnum'),
                BaseMapper::value($row, 'curso_codnum'),
                BaseMapper::value($row, 'curso_codalf'),
                BaseMapper::value($row, 'any_anyaca'),
                BaseMapper::value($row, 'otra_fecha'),
                BaseMapper::value($row, 'otra_fini'),
                BaseMapper::value($row, 'otra_ffin'),
                BaseMapper::value($row, 'id_estado'),
                BaseMapper::value($row, 'observaciones'),
                BaseMapper::value($row, 'motivos_denegacion')
            );
        }
        return null;
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $solicitides = [];
        foreach ($rows as $row) $solicitides[] = self::mapRowToEntity($row);
        return $solicitides;
    }
}
