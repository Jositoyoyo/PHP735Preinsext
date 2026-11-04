<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\Create;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateAdministradorUseCaseTest extends TestCase
{
    public function testCreateAdminPersistsGeneratedPasswordHash(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findByEmail')->with('admin@uimp.es')->willReturn(null);
        $repository->expects(self::once())
            ->method('save')
            ->with(self::callback(function (Administrador $admin): bool {
                return $admin->getEmail() === 'admin@uimp.es' && $admin->getPasswordHash() === 'hashed-secret';
            }));

        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->method('generate')->with(16)->willReturn('plain-secret');

        $hasher = $this->createMock(PasswordHasherInterface::class);
        $hasher->method('hash')->with('plain-secret')->willReturn('hashed-secret');

        $result = (new CreateAdministradorUseCase($repository, $generator, $hasher, $this->validValidator()))
            ->execute(new CreateAdministradorCommand('Admin', 'admin@uimp.es', false, true));

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(Administrador::class, $result->getData());
    }

    private function validValidator(): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());

        return $validator;
    }
}
