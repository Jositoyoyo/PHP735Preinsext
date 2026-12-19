<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\TipoCurso;

use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class TipoCursoDetailMapper
{
    public static function mapRow(?object $row): ?TipoCursoDetailReadModel
    {
        if ($row === null) {
            return null;
        }

        return new TipoCursoDetailReadModel(
            BaseMapper::nullableString(BaseMapper::value($row, 'codnum')),
            BaseMapper::nullableString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomes')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomen')),
            BaseMapper::nullableString(BaseMapper::value($row, 'desces')),
            BaseMapper::nullableString(BaseMapper::value($row, 'descen')),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'activo')),
            BaseMapper::nullableString(BaseMapper::value($row, 'tipo_codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'any_anyaca'))
        );
    }
}
