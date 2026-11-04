<?php

namespace Backoffice\Application\UseCase\Administrador\Update;

use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdateAdministradorUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $admins;
    /** @var ValidatorInterface */
    private $validator;

    public function __construct(AdministradorRepositoryInterface $admins, ValidatorInterface $validator)
    {
        $this->admins = $admins;
        $this->validator = $validator;
    }

    public function execute(string $id, UpdateAdministradorCommand $command): Result
    {
        $admin = $this->admins->findById($id);
        if ($admin === null) {
            return Result::badRequest('backoffice.users.messages.not_found');
        }

        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $existing = $this->admins->findByEmail($command->email);
        if ($existing !== null && $existing->getId() !== $admin->getId()) {
            return Result::badRequest('backoffice.users.messages.email_in_use');
        }

        $admin->setNombre($command->nombre);
        $admin->setEmail($command->email);
        $admin->setSuperUser((bool) $command->isSuperUser);
        $admin->setActive((bool) $command->isActive);

        $this->admins->update($admin);

        return Result::ok($admin);
    }
}
