<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Administrador;

use Backoffice\Application\ReadModel\Administrador\AdministradorDetailReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class AdministradorDetailMapper
{
    public static function mapRow(?object $row): ?AdministradorDetailReadModel
    {
        if (!$row) {
            return null;
        }

        return new AdministradorDetailReadModel(
            (string) BaseMapper::value($row, 'id'),
            (string) BaseMapper::value($row, 'nombre'),
            (string) BaseMapper::value($row, 'email'),
            BaseMapper::nullableDate($row, 'f_alta'),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'flg_superusr')),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'flg_activo'))
        );
    }
}
