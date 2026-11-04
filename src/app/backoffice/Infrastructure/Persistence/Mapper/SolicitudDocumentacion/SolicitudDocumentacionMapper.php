<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\SolicitudDocumentacion;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDocumentoItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class SolicitudDocumentacionMapper
{
    public static function mapRowToEntity(?object $row): ?SolicitudDocumentoItemReadModel
    {
        if ($row === null) {
            return null;
        }

        return new SolicitudDocumentoItemReadModel(
            BaseMapper::nullableDate(BaseMapper::value($row, 'falta')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'sol_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'file_name')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'file_type')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'final_name')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'upload_dir')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'full_path')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'doc_codnum')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'allowed_types')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'cfg_file_maxsize')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipoes')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipoen')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'desces')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'descen')),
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
}
