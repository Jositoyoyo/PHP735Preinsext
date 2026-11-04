<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Periodo;

use Backoffice\Application\ReadModel\Periodo\PeriodoDetailReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class PeriodoDetailMapper
{
    public static function mapRow(?object $row): ?PeriodoDetailReadModel
    {
        if (!$row) {
            return null;
        }

        return new PeriodoDetailReadModel(
            (string) BaseMapper::value($row, 'codnum'),
            BaseMapper::string($row, 'descperiodo'),
            BaseMapper::date($row, 'datdesde'),
            BaseMapper::date($row, 'dathasta'),
            BaseMapper::string($row, 'any_anyaca'),
            BaseMapper::spanishFlag($row, 'flgabierto')
        );
    }
}
