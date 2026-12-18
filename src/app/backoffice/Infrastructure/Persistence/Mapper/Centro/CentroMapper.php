<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Centro;

use Backoffice\Domain\Entity\Centro\Centro;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class CentroMapper
{
    public static function mapRowsToEntity(array $rows): array
    {
        $centros = [];
        foreach ($rows as $row) {
            $codigo = trim((string) BaseMapper::value($row, 'codnum'));
            if ($codigo !== '') {
                $centros[] = new Centro($codigo, BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'nomid1')));
            }
        }
        return $centros;
    }
}
