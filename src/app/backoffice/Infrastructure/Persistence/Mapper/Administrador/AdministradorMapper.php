<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Administrador;

use Backoffice\Domain\Entity\Administrador\Administrador;
use Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper;

class AdministradorMapper
{
    /**
     * Map database row to Administrador entity.
     *
     * @param object|null $row Row from Oracle query
     * @return Administrador|null
     */
    public static function mapRowToEntity(?object $row): ?Administrador
    {
        if (!$row) {
            return null;
        }

        return new Administrador(
            BaseMapper::value($row, 'id'),
            BaseMapper::value($row, 'nombre'),
            BaseMapper::value($row, 'email'),
            BaseMapper::value($row, 'password'),
            BaseMapper::date(BaseMapper::value($row, 'f_alta')),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'flg_superusr')),
            BaseMapper::truthyFlag(BaseMapper::value($row, 'flg_activo')),
            BaseMapper::nullableString($row, 'temporary_password'),
            BaseMapper::nullableDate($row, 'temporary_password_expires_at'),
            BaseMapper::truthyFlag(BaseMapper::optionalValue($row, 'flg_must_change_password', 'N')),
            BaseMapper::nullableDate($row, 'password_updated_at')
        );
    }

    /**
     * Map multiple rows to Administrador entities.
     *
     * @param array $rows Array of rows from Oracle query
     * @return Administrador[]
     */
    public static function mapRowsToEntity(array $rows = []): array
    {
        $admins = [];
        foreach ($rows as $row) {
            $admin = self::mapRowToEntity($row);
            if ($admin) {
                $admins[] = $admin;
            }
        }
        return $admins;
    }

}
