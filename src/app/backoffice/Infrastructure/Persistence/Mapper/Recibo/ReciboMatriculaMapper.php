<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Recibo;

use Backoffice\Domain\Entity\Recibo\ReciboMatricula;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class ReciboMatriculaMapper
{
    public static function mapRowToEntity(object $row): ReciboMatricula
    {
        $reference   = BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'refreb'));
        $issuedAt    = BaseMapper::nullableDate(BaseMapper::value($row, 'datemi'));
        $amount      = BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'impreb'));
        $invalidFlag = BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'flginv'));
        $datcob = BaseMapper::nullableDate(BaseMapper::value($row, 'datcob'));
        $impcob = BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'impcob'));
        $method = BaseMapper::nullableTrimmedString(BaseMapper::value($row, 'desid1'));

        return new ReciboMatricula($reference, $issuedAt, $amount, $datcob, $impcob, $method, $invalidFlag === 'N');
    }

    public static function mapRowsToEntity(array $rows = []): array
    {
        $entities = [];
        foreach ($rows as $row) {
            $entities[] = self::mapRowToEntity($row);
        }
        return $entities;
    }

}
