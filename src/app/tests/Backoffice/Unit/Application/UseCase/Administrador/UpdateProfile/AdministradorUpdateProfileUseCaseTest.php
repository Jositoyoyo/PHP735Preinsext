<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\UpdateProfile;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfileNameCommand;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfilePasswordCommand;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfileUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AdministradorUpdateProfileUseCaseTest extends TestCase
{
    public function testUpdateNombreRejectsInvalidRequestBeforeRepositoryLookup(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::never())->method('findById');
        $repository->expects(self::never())->method('update');

        $result = (new AdministradorUpdateProfileUseCase($repository, $this->sha256Hasher(), $this->validatorWithViolation('backoffice.profile.messages.nombre_required')))
            ->updateNombre(new AdministradorUpdateProfileNameCommand(1, '   '));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.profile.messages.nombre_required', $result->getMessage());
    }

    public function testUpdateNombreRejectsMissingAdmin(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(1)->willReturn(null);
        $repository->expects(self::never())->method('update');

        $result = (new AdministradorUpdateProfileUseCase($repository, $this->sha256Hasher(), $this->validValidator()))
            ->updateNombre(new AdministradorUpdateProfileNameCommand(1, 'Admin'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.profile.messages.not_found', $result->getMessage());
    }

    public function testExecuteUpdatesTrimmedName(): void
    {
        $admin = $this->admin();
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(1)->willReturn($admin);
        $repository->expects(self::once())->method('update')->with($admin);

        $result = (new AdministradorUpdateProfileUseCase($repository, $this->sha256Hasher(), $this->validValidator()))
            ->execute(new AdministradorUpdateProfileNameCommand(1, '  Nuevo Nombre  '));

        self::assertTrue($result->isSuccess());
        self::assertSame($admin, $result->getData());
        self::assertSame('Nuevo Nombre', $admin->getNombre());
    }

    public function testUpdatePasswordRejectsInvalidRequestBeforeRepositoryLookup(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::never())->method('findById');
        $repository->expects(self::never())->method('update');

        $result = (new AdministradorUpdateProfileUseCase($repository, $this->sha256Hasher(), $this->validatorWithViolation('backoffice.profile.messages.password_required')))
            ->updatePassword(new AdministradorUpdateProfilePasswordCommand(1, '   ', '   '));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.profile.messages.password_required', $result->getMessage());
    }

    public function testUpdatePasswordRejectsMissingAdmin(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(1)->willReturn(null);
        $repository->expects(self::never())->method('update');

        $result = (new AdministradorUpdateProfileUseCase($repository, $this->sha256Hasher(), $this->validValidator()))
            ->updatePassword(new AdministradorUpdateProfilePasswordCommand(1, 'password123', 'password123'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.profile.messages.not_found', $result->getMessage());
    }

    public function testUpdatePasswordStoresSha256Hash(): void
    {
        $admin = $this->admin();
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with(1)->willReturn($admin);
        $repository->expects(self::once())->method('update')->with($admin);

        $result = (new AdministradorUpdateProfileUseCase($repository, $this->sha256Hasher(), $this->validValidator()))
            ->updatePassword(new AdministradorUpdateProfilePasswordCommand(1, ' password123 ', 'password123'));

        self::assertTrue($result->isSuccess());
        self::assertSame($admin, $result->getData());
        self::assertSame(hash('sha256', 'password123'), $admin->getPasswordHash());
    }

    private function admin(): Administrador
    {
        return new Administrador(1, 'Admin', 'admin@uimp.es', 'old-hash', new \DateTime(), false, true);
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
            new ConstraintViolation($message, null, [], null, 'nombre', null),
        ]));

        return $validator;
    }
}
