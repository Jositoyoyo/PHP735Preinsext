<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextAdministradores extends OracleDatabase
{
    /**
     * Find admin by email.
     *
     * @param string $email
     * @return object|null
     */
    public function findByEmail(string $email): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_administradores WHERE email = :email";
        $this->query->prepare($sql);
        $this->query->bindParam(':email', $email);
        return $this->query->execute()->fetchObject();
    }

    /**
     * Find admin by ID.
     *
     * @param string $id
     * @return object|null
     */
    public function findById(string $id): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_administradores WHERE id = :id";
        $this->query->prepare($sql);
        $this->query->bindParam(':id', $id);
        return $this->query->execute()->fetchObject();
    }

    /**
     * Find all admin users.
     *
     * @return object[]
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_administradores ORDER BY nombre";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObjectAll();
    }

    public function create(string $nombre, string $email, string $passwordHash, bool $isSuperUser, bool $isActive): ?object
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.crear_admin(
            :p_nombre,
            :p_email,
            :p_password,
            :p_flg_superusr,
            :p_flg_activo,
            :p_temporary_password,
            :p_temporary_password_expires,
            :p_flg_must_change_password,
            :p_password_updated_at,
            :p_id
        ); END;';

        $inputParams = [
            [':p_nombre', $nombre, 255],
            [':p_email', $email, 255],
            [':p_password', $passwordHash, 255],
            [':p_flg_superusr', $isSuperUser ? 'S' : 'N', 1],
            [':p_flg_activo', $isActive ? 'S' : 'N', 1],
            [':p_temporary_password', null, 255],
            [':p_temporary_password_expires', null, 20],
            [':p_flg_must_change_password', 'N', 1],
            [':p_password_updated_at', null, 20],
        ];
        $outputParams = [
            [':p_id', 50],
        ];

        $result = $this->query->callProcedure($sql, $inputParams, $outputParams);
        $nextId = (string) ($result[':p_id'] ?? '');

        return $this->findById($nextId);
    }

    public function update(
        string $id,
        string $nombre,
        string $email,
        string $passwordHash,
        bool $isSuperUser,
        bool $isActive,
        ?string $temporaryPasswordHash,
        ?\DateTime $temporaryPasswordExpiresAt,
        bool $mustChangePassword,
        ?\DateTime $passwordUpdatedAt
    ): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_admin(
            :p_id,
            :p_nombre,
            :p_email,
            :p_password,
            :p_flg_superusr,
            :p_flg_activo,
            :p_temporary_password,
            :p_temporary_password_expires,
            :p_flg_must_change_password,
            :p_password_updated_at
        ); END;';

        $inputParams = [
            [':p_id', $id, 50],
            [':p_nombre', $nombre, 255],
            [':p_email', $email, 255],
            [':p_password', $passwordHash, 255],
            [':p_flg_superusr', $isSuperUser ? 'S' : 'N', 1],
            [':p_flg_activo', $isActive ? 'S' : 'N', 1],
            [':p_temporary_password', $temporaryPasswordHash, 255],
            [':p_temporary_password_expires', $this->dateParam($temporaryPasswordExpiresAt), 20],
            [':p_flg_must_change_password', $mustChangePassword ? 'S' : 'N', 1],
            [':p_password_updated_at', $this->dateParam($passwordUpdatedAt), 20],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function deleteById(string $id): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_admin(:p_id); END;';
        $inputParams = [
            [':p_id', $id, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    private function dateParam(?\DateTime $date): ?string
    {
        if ($date === null) {
            return null;
        }

        return $date->format('Y-m-d');
    }
}
