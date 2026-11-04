<?php

namespace Backoffice\Application\UseCase\Security\Login;

use Backoffice\Application\ReadModel\Administrador\AdministradorLoginResponseReadModel;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorLoginUseCase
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
    )
    {
        $this->adminUsers = $adminUsers;
        $this->passwordHasher = $passwordHasher;
        $this->validator = $validator;
    }

    public function execute(AdministradorLoginCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $admin = $this->adminUsers->findByEmail($command->getEmail());
        if ($admin === null || !$admin->isActive()) {
            return Result::badRequest('Email o clave invalidos');
        }

        if ($this->passwordHasher->verify($command->getPassword(), $admin->getPasswordHash()))
        {
            return Result::ok(AdministradorLoginResponseReadModel::fromAdministrador($admin, $admin->mustChangePassword()));
        }

        $temporaryPasswordHash = $admin->getTemporaryPasswordHash();

        if ($temporaryPasswordHash === null || !$this->passwordHasher->verify($command->getPassword(), $temporaryPasswordHash)) {
            return Result::badRequest('Email o clave invalidos');
        }

        if ($admin->isTemporaryPasswordExpired(new \DateTime())) {
            return Result::badRequest('backoffice.login.recover.messages.temporary_expired');
        }

        return Result::ok(AdministradorLoginResponseReadModel::fromAdministrador($admin, true));
        
    }
}
