<?php

namespace Backoffice\Domain\Repository\Administrador;

use Backoffice\Domain\Entity\Administrador\Administrador;

interface AdministradorRepositoryInterface
{
    public function findByEmail(string $email): ?Administrador;

    public function findById(string $id): ?Administrador;

    public function save(Administrador $administrador): void;

    public function update(Administrador $administrador): void;

    public function delete(Administrador $administrador): void;
}
