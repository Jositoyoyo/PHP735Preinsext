<?php

namespace Backoffice\Application\UseCase\Security\ChangePassword;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorChangePasswordUseCase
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

    public function execute(AdministradorChangePasswordCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $admin = $this->adminUsers->findById($command->adminId);

        if ($admin === null || !$admin->isActive()) {
            return Result::badRequest('backoffice.password_change.messages.session_invalid');
        }

        if (!$admin->mustChangePassword()) {
            return Result::badRequest('backoffice.password_change.messages.session_invalid');
        }

        $newPasswordHash = $this->passwordHasher->hash($command->password);

        if ($admin->getTemporaryPasswordHash() !== null && hash_equals($admin->getTemporaryPasswordHash(), $newPasswordHash)) {
            return Result::badRequest('backoffice.password_change.messages.same_as_temporary');
        }

        $admin->completePasswordChange($newPasswordHash, new \DateTime());
        $this->adminUsers->update($admin);

        return Result::ok($admin);
    }
}
