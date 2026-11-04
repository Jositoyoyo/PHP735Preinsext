<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\Close;

use Backoffice\Application\UseCase\Administrador\Close\CloseAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Close\CloseAdministradorUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;

class CloseAdministradorUseCaseTest extends TestCase
{
    public function testCloseAdminUpdatesActiveFlag(): void
    {
        $admin = new Administrador(1, 'Admin', 'admin@uimp.es', 'hash', new \DateTime(), false, true);
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with(1)->willReturn($admin);
        $repository->expects(self::once())->method('update')->with($admin);

        $result = (new CloseAdministradorUseCase($repository))->execute(new CloseAdministradorCommand(1));

        self::assertTrue($result->isSuccess());
        self::assertFalse($admin->isActive());
    }
}
