<?php

namespace Backoffice\Application\UseCase\Administrador\Open;

use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;

class OpenAdministradorUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $admins;

    public function __construct(AdministradorRepositoryInterface $admins)
    {
        $this->admins = $admins;
    }

    public function execute(OpenAdministradorCommand $command): Result
    {
        $admin = $this->admins->findById($command->getId());
        if ($admin === null) {
            return Result::badRequest('backoffice.users.messages.not_found');
        }

        $admin->setActive(true);
        $this->admins->update($admin);

        return Result::ok($admin);
    }
}
