<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class PresupuestoDocumentMapper
{
    public static function mapRow(?object $row): ?PresupuestoPdf
    {
        if ($row === null) {
            return null;
        }

        return PresupuestoPdf::reconstitute(
            BaseMapper::string($row, 'codnum'),
            BaseMapper::string($row, 'presupuesto_codnum'),
            BaseMapper::string($row, 'version'),
            BaseMapper::string($row, 'nombre'),
            BaseMapper::string($row, 'ruta'),
            BaseMapper::string($row, 'mime_type'),
            BaseMapper::int($row, 'tamano'),
            BaseMapper::string($row, 'sha256'),
            BaseMapper::date($row, 'fecha_creacion')
        );
    }
}
