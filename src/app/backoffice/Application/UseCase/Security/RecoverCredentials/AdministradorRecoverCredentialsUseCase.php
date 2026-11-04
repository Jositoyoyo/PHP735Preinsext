<?php

namespace Backoffice\Application\UseCase\Security\RecoverCredentials;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Contract\Email\MailerInterface;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorRecoverCredentialsUseCase
{
    /** @var AdministradorRepositoryInterface */
    private $adminUsers;
    /** @var ValidatorInterface */
    private $validator;
    /** @var CommandRunnerInterface */
    private $commandRunner;

    public function __construct(AdministradorRepositoryInterface $adminUsers, ValidatorInterface $validator, CommandRunnerInterface $commandRunner) 
    {
        $this->adminUsers = $adminUsers;
        $this->validator = $validator;
        $this->commandRunner = $commandRunner;
    }

    public function execute(AdministradorRecoverCredentialsCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $admin = $this->adminUsers->findByEmail($command->email);
        if ($admin === null || !$admin->isActive()) 
        {
            return Result::badRequest('backoffice.login.recover.messages.not_found');
        }

        $this->commandRunner->runAsync(
            CommandRequest::fromParts([
                'php',
                'console-app.php',
                'backoffice:security-recover-credentials',
                '--codnum=' . $admin->getId(),
            ])
        );

        return Result::ok();
    }


}
