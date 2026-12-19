<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Curso;

use Backoffice\Domain\Entity\Curso\Curso;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class CursoMapper
{
    public static function mapRowToEntity(?object $row): ?Curso
    {
        if ($row === null) {
            return null;
        }

        return Curso::create(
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
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'semana_desces')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'semana_descen')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes_desces')),
            BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'mes_descen')),
            BaseMapper::nullableString(BaseMapper::optionalValue($row, 'tipocurso_codnum', null))
        );
    }

    /**
     * Map multiple rows to entities.
     *
     * @param array $rows Array of rows from Oracle query
     * @return Curso[]
     */
    public static function mapRowsToEntity(array $rows = []): array
    {
        $cursos = [];
        foreach ($rows as $row) {
            $curso = self::mapRowToEntity($row);
            if ($curso !== null) {
                $cursos[] = $curso;
            }
        }

        return $cursos;
    }

}
