<?php

namespace Backoffice\Application\UseCase\Administrador\Get;

use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorDetailRepositoryInterface;

use Base\Shared\Application\Result\Result;

class GetAdministradorUseCase
{
    /** @var AdministradorDetailRepositoryInterface */
    private $admins;

    public function __construct(AdministradorDetailRepositoryInterface $admins)
    {
        $this->admins = $admins;
    }

    public function execute(string $id): Result
    {
        $admin = $this->admins->findById($id);
        if ($admin === null) {
            return Result::badRequest('backoffice.users.messages.not_found');
        }

        return Result::ok($admin);
    }
}
