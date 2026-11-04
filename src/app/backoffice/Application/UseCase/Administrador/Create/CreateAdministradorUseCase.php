<?php

namespace Backoffice\Application\UseCase\Administrador\Create;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateAdministradorUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $admins;
    /** @var PasswordGeneratorInterface */
    private $passwordGenerator;
    /** @var PasswordHasherInterface */
    private $passwordHasher;
    /** @var ValidatorInterface */
    private $validator;

    public function __construct(
        AdministradorRepositoryInterface $admins,
        PasswordGeneratorInterface $passwordGenerator,
        PasswordHasherInterface $passwordHasher,
        ValidatorInterface $validator
    ) {
        $this->admins = $admins;
        $this->passwordGenerator = $passwordGenerator;
        $this->passwordHasher = $passwordHasher;
        $this->validator = $validator;
    }

    public function execute(CreateAdministradorCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        if ($this->admins->findByEmail($command->email) !== null) {
            return Result::badRequest('backoffice.users.messages.email_in_use');
        }

        $plainPassword = $this->passwordGenerator->generate(16);
        $hashPassword = $this->passwordHasher->hash($plainPassword);

        $admin = Administrador::create(
            $command->nombre,
            $command->email,
            $hashPassword,
            (bool) $command->isSuperUser,
            (bool) $command->isActive
        );

        $this->admins->save($admin);

        return Result::ok($admin);
    }
}
