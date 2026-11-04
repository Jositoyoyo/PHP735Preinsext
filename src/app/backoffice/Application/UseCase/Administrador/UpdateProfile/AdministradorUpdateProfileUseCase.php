<?php

namespace Backoffice\Application\UseCase\Administrador\UpdateProfile;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorUpdateProfileUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $adminUsers;

    /** @var PasswordHasherInterface */
    private $passwordHasher;

    /** @var ValidatorInterface */
    private $validator;

    public function __construct(
        AdministradorRepositoryInterface $adminUsers,
        PasswordHasherInterface $passwordHasher,
        ValidatorInterface $validator
    ) {
        $this->adminUsers = $adminUsers;
        $this->passwordHasher = $passwordHasher;
        $this->validator = $validator;
    }

    public function execute(AdministradorUpdateProfileNameCommand $command): Result
    {
        return $this->updateNombre($command);
    }

    public function updateNombre(AdministradorUpdateProfileNameCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $admin = $this->adminUsers->findById($command->adminId);
        if ($admin === null) {
            return Result::badRequest('backoffice.profile.messages.not_found');
        }

        $admin->setNombre($command->nombre);
        $this->adminUsers->update($admin);

        return Result::ok($admin);
    }

    public function updatePassword(AdministradorUpdateProfilePasswordCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $admin = $this->adminUsers->findById($command->adminId);
        if ($admin === null) {
            return Result::badRequest('backoffice.profile.messages.not_found');
        }

        $admin->setPasswordHash($this->passwordHasher->hash($command->password));
        $this->adminUsers->update($admin);

        return Result::ok($admin);
    }
}
