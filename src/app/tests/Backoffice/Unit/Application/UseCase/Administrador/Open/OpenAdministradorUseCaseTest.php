<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\Open;

use Backoffice\Application\UseCase\Administrador\Open\OpenAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Open\OpenAdministradorUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Unit/Application/UseCase/Administrador/Open/OpenAdministradorUseCaseTest.php --do-not-cache-result
class OpenAdministradorUseCaseTest extends TestCase
{
    public function testOpenAdminUpdatesActiveFlag(): void
    {
        $admin = new Administrador(1, 'Admin', 'admin@uimp.es', 'hash', new \DateTime(), false, false);
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with(1)->willReturn($admin);
        $repository->expects(self::once())->method('update')->with($admin);

        $result = (new OpenAdministradorUseCase($repository))->execute(new OpenAdministradorCommand(1));

        self::assertTrue($result->isSuccess());
        self::assertTrue($admin->isActive());
    }

    public function testOpenAdminReturnsBadRequestWhenAdminNotFound(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with(1)->willReturn(null);

        $result = (new OpenAdministradorUseCase($repository))->execute(new OpenAdministradorCommand(1));

        self::assertFalse($result->isSuccess());
        self::assertEquals('backoffice.users.messages.not_found', $result->getMessage());
    }
}
