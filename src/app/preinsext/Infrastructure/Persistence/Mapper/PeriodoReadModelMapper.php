<?php

namespace Preinsext\Infrastructure\Persistence\Mapper;

use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;
use Preinsext\Application\ReadModel\PeriodoReadModel;

class PeriodoReadModelMapper
{
    public static function mapRowToEntity(?object $row): ?PeriodoReadModel
    {
        if ($row === null) {
            return null;
        }

        return new PeriodoReadModel(
            BaseMapper::string($row, 'codnum'),
            BaseMapper::string($row, 'descperiodo'),
            BaseMapper::date($row, 'datdesde'),
            BaseMapper::date($row, 'dathasta'),
            BaseMapper::string($row, 'any_anyaca'),
            BaseMapper::string($row, 'flgabierto')
        );
    }
}
