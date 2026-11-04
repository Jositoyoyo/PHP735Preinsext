<?php

namespace Preinsext\Infrastructure\Persistence\Mapper;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Preinsext\Domain\Entity\Documentacion;
 
class SolicitudDocumentacionMapper
{
    public static function mapRowToEntity(?object $row): ?Documentacion
    {
        if ($row === null) {
            return null;
        }

        return Documentacion::create(
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'falta')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'sol_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'doc_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'file_name')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'file_type')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'final_name')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'upload_dir')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'full_path')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'allowed_types')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'cfg_file_maxsize')),
            self::firstTrimmedString($row, ['tipo', 'tipoes']),
            self::firstTrimmedString($row, ['descripcion', 'desces']),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'flgobliga')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'flgactivo')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'flgvisible')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'orden'))
        );
    }

    public static function mapRowsToEntity(array $rows): array
    {
        $documentos = [];
        foreach ($rows as $row) {
            $documento = self::mapRowToEntity($row);
            if ($documento !== null) {
                $documentos[] = $documento;
            }
        }

        return $documentos;
    }

    private static function firstTrimmedString(object $row, array $columns): ?string
    {
        foreach ($columns as $column) {
            $value = BaseMapper::nullableTrimmedString(BaseMapper::value($row, $column));
            if ($value !== null) {
                return $value;
            }
        }

        return null;
    }
}
