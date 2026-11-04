<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\SolicitudPreferencias;

use Backoffice\Domain\Entity\Solicitud\SolicitudPreferencias;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class SolicitudPreferenciasMapper
{
    public static function mapRowToEntity(?object $row): ?SolicitudPreferencias
    {
        
        if ($row === null) 
        {
            return null;
        }

        return SolicitudPreferencias::create(
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'sol_codnum')) ?: '0',
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'id_estado')),
            BaseMapper::nullableTrimmedString(
                BaseMapper::value($row, 'desces')
                    ?? BaseMapper::value($row, 'descripcion')
            ),
            BaseMapper::nullableDate(BaseMapper::value($row, 'falta')),
            BaseMapper::nullableDate(BaseMapper::value($row, 'fmodif')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'observaciones')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'motivos_denegacion'))
        );
    }

}
