<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Security\Login;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Application\UseCase\Security\Login\AdministradorLoginCommand;
use Backoffice\Application\UseCase\Security\Login\AdministradorLoginUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Unit/Application/Security/AdminLoginUseCaseTest.php --do-not-cache-result
class AdministradorLoginUseCaseTest extends TestCase
{
    public function testRejectsInvalidRequestBeforeRepositoryLookup(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::never())->method('findByEmail');
        $hasher = $this->createMock(PasswordHasherInterface::class);
        $hasher->expects(self::never())->method('verify');

        $result = (new AdministradorLoginUseCase($repository, $hasher, $this->validatorWithViolation('Email y clave son requeridos')))
            ->execute(new AdministradorLoginCommand('', ''));

        self::assertFalse($result->isSuccess());
        self::assertSame('Email y clave son requeridos', $result->getMessage());
    }

    public function testLoginNormalReturnsAuthenticatedResponse(): void
    {
        $admin = $this->admin();
        $repository = $this->repositoryReturning($admin);
        $verifier = $this->verifier([
            ['secret', 'main-hash', true],
        ]);

        $result = (new AdministradorLoginUseCase($repository, $verifier, $this->validValidator()))
            ->execute(new AdministradorLoginCommand('admin@uimp.es', 'secret'));

        self::assertTrue($result->isSuccess());
        self::assertFalse($result->getData()->requiresPasswordChange());
    }

    public function testLoginWithTemporaryPasswordRequiresPasswordChange(): void
    {
        $admin = $this->admin();
        $admin->setTemporaryPassword('temporary-hash', new \DateTime('+1 hour'));
        $repository = $this->repositoryReturning($admin);
        $verifier = $this->verifier([
            ['temporal123', 'main-hash', false],
            ['temporal123', 'temporary-hash', true],
        ]);

        $result = (new AdministradorLoginUseCase($repository, $verifier, $this->validValidator()))
            ->execute(new AdministradorLoginCommand('admin@uimp.es', 'temporal123'));

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->getData()->requiresPasswordChange());
    }

    public function testLoginWithExpiredTemporaryPasswordFails(): void
    {
        $admin = $this->admin();
        $admin->setTemporaryPassword('temporary-hash', new \DateTime('-1 hour'));
        $repository = $this->repositoryReturning($admin);
        $verifier = $this->verifier([
            ['temporal123', 'main-hash', false],
            ['temporal123', 'temporary-hash', true],
        ]);

        $result = (new AdministradorLoginUseCase($repository, $verifier, $this->validValidator()))
            ->execute(new AdministradorLoginCommand('admin@uimp.es', 'temporal123'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.login.recover.messages.temporary_expired', $result->getMessage());
    }

    private function admin(): Administrador
    {
        return new Administrador(1, 'Admin', 'admin@uimp.es', 'main-hash', new \DateTime(), true, true);
    }

    private function repositoryReturning(Administrador $admin): AdministradorRepositoryInterface
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findByEmail')->with('admin@uimp.es')->willReturn($admin);

        return $repository;
    }

    private function verifier(array $calls): PasswordHasherInterface
    {
        $verifier = $this->createMock(PasswordHasherInterface::class);
        $verifier->expects(self::exactly(count($calls)))
            ->method('verify')
            ->withConsecutive(...array_map(function (array $call): array {
                return [$call[0], $call[1]];
            }, $calls))
            ->willReturnOnConsecutiveCalls(...array_map(function (array $call): bool {
                return $call[2];
            }, $calls));

        return $verifier;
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
