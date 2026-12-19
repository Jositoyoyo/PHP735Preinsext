<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class TipoCursoMapper
{
    public static function mapRowToEntity(?object $row): ?TipoCurso
    {
        if ($row === null) {
            return null;
        }

        return TipoCurso::create(
            BaseMapper::nullableString(BaseMapper::value($row, 'codnum')),
            BaseMapper::nullableString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomes')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomen')),
            BaseMapper::nullableString(BaseMapper::value($row, 'desces')),
            BaseMapper::nullableString(BaseMapper::value($row, 'descen')),
            BaseMapper::nullableString(BaseMapper::value($row, 'activo')),
            BaseMapper::nullableString(BaseMapper::value($row, 'tipo_codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'any_anyaca'))
        );
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $tiposCurso = [];
        foreach ($rows as $row) {
            $tipoCurso = self::mapRowToEntity($row);
            if ($tipoCurso !== null) {
                $tiposCurso[] = $tipoCurso;
            }
        }

        return $tiposCurso;
    }
}
