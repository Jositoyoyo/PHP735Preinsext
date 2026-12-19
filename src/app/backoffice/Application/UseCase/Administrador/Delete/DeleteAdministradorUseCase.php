<?php

namespace Backoffice\Application\UseCase\Administrador\Delete;

use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;

class DeleteAdministradorUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $admins;

    public function __construct(AdministradorRepositoryInterface $admins)
    {
        $this->admins = $admins;
    }

    public function execute(DeleteAdministradorCommand $command): Result
    {
        $admin = $this->admins->findById($command->getId());
        if ($admin === null) {
            return Result::badRequest('backoffice.users.messages.not_found');
        }

        try {
            $this->admins->delete($admin);
            if ($this->admins->findById($command->getId()) !== null) {
                return Result::badRequest('backoffice.users.messages.delete_failed');
            }
        } catch (\Throwable $exception) {
            return Result::badRequest('backoffice.users.messages.delete_failed');
        }

        return Result::ok($admin);
    }
}
