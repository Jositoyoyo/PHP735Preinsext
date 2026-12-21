<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Curso;

use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class CursoDetailMapper
{
    public static function mapRow(?object $row): ?CursoDetailReadModel
    {
        if ($row === null) {
            return null;
        }

        return new CursoDetailReadModel(
            BaseMapper::nullableString(BaseMapper::value($row, 'codnum')),
            BaseMapper::nullableString(BaseMapper::value($row, 'codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomes')),
            BaseMapper::nullableString(BaseMapper::value($row, 'nomen')),
            BaseMapper::nullableString(BaseMapper::optionalValue($row, 'desces', BaseMapper::value($row, 'desc1'))),
            BaseMapper::nullableString(BaseMapper::optionalValue($row, 'descen', BaseMapper::value($row, 'desc3'))),
            BaseMapper::nullableString(BaseMapper::value($row, 'centro')),
            BaseMapper::nullableString(BaseMapper::value($row, 'any_anyaca')),
            BaseMapper::nullableString(BaseMapper::value($row, 'tipo_codalf')),
            BaseMapper::nullableString(BaseMapper::value($row, 'fecha_inicio')),
            BaseMapper::nullableString(BaseMapper::value($row, 'fecha_fin')),
            BaseMapper::nullableString(BaseMapper::value($row, 'numhor')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'num_semanas')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'anio')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'activo')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'tipocurso_codnum'))
        );
    }
}
