<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\UxxiTipoCurso;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class UxxiTipoCursoMapper
{
    /** @return UxxiTipoCurso[] */
    public static function mapRowsToEntity(array $rows): array
    {
        $tipos = [];
        foreach ($rows as $row) {
            $codigo = trim((string) BaseMapper::value($row, 'codalf'));
            if ($codigo !== '') {
                $tipos[] = new UxxiTipoCurso(
                    $codigo,
                    BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'nomid1')),
                    BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'nomid3'))
                );
            }
        }
        return $tipos;
    }
}
