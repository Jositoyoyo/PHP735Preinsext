<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Security\ChangePassword;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordCommand;
use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorChangePasswordUseCaseTest extends TestCase
{
    public function testRejectsInvalidRequestBeforeRepositoryLookup(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::never())->method('findById');
        $hasher = $this->createMock(PasswordHasherInterface::class);
        $hasher->expects(self::never())->method('hash');

        $result = (new AdministradorChangePasswordUseCase($repository, $hasher, $this->validatorWithViolation('backoffice.password_change.messages.password_required')))
            ->execute(new AdministradorChangePasswordCommand(1, '', ''));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.password_change.messages.password_required', $result->getMessage());
    }

    public function testRejectsPasswordEqualToTemporaryPassword(): void
    {
        $admin = $this->adminWithTemporaryPassword('password123');
        $repository = $this->repositoryReturning($admin);
        $repository->expects(self::never())->method('update');

        $result = (new AdministradorChangePasswordUseCase($repository, $this->sha256Hasher(), $this->validValidator()))
            ->execute(new AdministradorChangePasswordCommand(1, 'password123', 'password123'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.password_change.messages.same_as_temporary', $result->getMessage());
    }

    public function testStoresFinalPasswordAndInvalidatesTemporaryPassword(): void
    {
        $admin = $this->adminWithTemporaryPassword('temporary123');
        $repository = $this->repositoryReturning($admin);
        $repository->expects(self::once())->method('update')->with($admin);

        $result = (new AdministradorChangePasswordUseCase($repository, $this->sha256Hasher(), $this->validValidator()))
            ->execute(new AdministradorChangePasswordCommand(1, 'password123', 'password123'));

        self::assertTrue($result->isSuccess());
        self::assertSame(hash('sha256', 'password123'), $admin->getPasswordHash());
        self::assertNull($admin->getTemporaryPasswordHash());
        self::assertNull($admin->getTemporaryPasswordExpiresAt());
        self::assertFalse($admin->mustChangePassword());
        self::assertInstanceOf(\DateTime::class, $admin->getPasswordUpdatedAt());
    }

    private function adminWithTemporaryPassword(string $temporaryPassword): Administrador
    {
        $admin = new Administrador(1, 'Admin', 'admin@uimp.es', 'old-hash', new \DateTime(), true, true);
        $admin->setTemporaryPassword(hash('sha256', $temporaryPassword), new \DateTime('+1 hour'));

        return $admin;
    }

    private function repositoryReturning(Administrador $admin): AdministradorRepositoryInterface
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with(1)->willReturn($admin);

        return $repository;
    }

    private function sha256Hasher(): PasswordHasherInterface
    {
        return new class implements PasswordHasherInterface {
            public function hash(string $plainPassword): string
            {
                return hash('sha256', $plainPassword);
            }

            public function verify(string $plainPassword, string $storedPasswordHash): bool
            {
                return hash_equals($storedPasswordHash, $this->hash($plainPassword));
            }
        };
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
            new ConstraintViolation($message, null, [], null, 'password', null),
        ]));

        return $validator;
    }
}
