<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Administrador;

use Backoffice\Application\ReadModel\Administrador\AdministradorListItemReadModel;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class AdministradorListItemMapper
{
    public static function mapRow(?object $row): ?AdministradorListItemReadModel
    {
        if (!$row) {
            return null;
        }

        return new AdministradorListItemReadModel(
            (string) BaseMapper::value($row, 'id'),
            (string) BaseMapper::value($row, 'nombre'),
            (string) BaseMapper::value($row, 'email'),
            BaseMapper::nullableDate($row, 'f_alta'),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'flg_superusr')),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'flg_activo'))
        );
    }

    /**
     * @return AdministradorListItemReadModel[]
     */
    public static function mapRows(array $rows = []): array
    {
        $items = [];
        foreach ($rows as $row) {
            $item = self::mapRow($row);
            if ($item !== null) {
                $items[] = $item;
            }
        }

        return $items;
    }
}
