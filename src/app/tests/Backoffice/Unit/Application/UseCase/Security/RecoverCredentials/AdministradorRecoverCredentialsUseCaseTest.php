<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Security\RecoverCredentials;

use Backoffice\Application\UseCase\Security\RecoverCredentials\AdministradorRecoverCredentialsCommand;
use Backoffice\Application\UseCase\Security\RecoverCredentials\AdministradorRecoverCredentialsUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorRecoverCredentialsUseCaseTest extends TestCase
{
    public function testRejectsInvalidRequestBeforeRepositoryLookup(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::never())->method('findByEmail');
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::never())->method('runAsync');

        $result = (new AdministradorRecoverCredentialsUseCase(
            $repository,
            $this->validatorWithViolation('backoffice.login.recover.messages.email_invalid'),
            $runner
        ))->execute(new AdministradorRecoverCredentialsCommand('bad'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.login.recover.messages.email_invalid', $result->getMessage());
    }

    public function testRecoveryQueuesCredentialCommandForActiveAdmin(): void
    {
        $admin = new Administrador(1, 'Admin', 'admin@uimp.es', 'main-hash', new \DateTime(), true, true);
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findByEmail')->with('admin@uimp.es')->willReturn($admin);
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::once())
            ->method('runAsync')
            ->with(self::callback(function (CommandRequest $request): bool {
                return $request->toArray() === [
                    'php',
                    'console-app.php',
                    'backoffice:security-recover-credentials',
                    '--codnum=1',
                ];
            }));

        $result = (new AdministradorRecoverCredentialsUseCase(
            $repository,
            $this->validValidator(),
            $runner
        ))->execute(new AdministradorRecoverCredentialsCommand('ADMIN@UIMP.ES'));

        self::assertTrue($result->isSuccess());
    }

    private function validValidator(): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        return $validator;
    }

    private function validatorWithViolation(string $message): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList([
            new ConstraintViolation($message, null, [], null, 'email', null),
        ]));

        return $validator;
    }
}
