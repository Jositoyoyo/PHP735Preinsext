<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\Delete;

use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use PHPUnit\Framework\TestCase;

class DeleteAdministradorUseCaseTest extends TestCase
{
    public function testDeletesAdministratorAndConfirmsItIsGone(): void
    {
        $admin = $this->admin();
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::exactly(2))->method('findById')->with('42')->willReturnOnConsecutiveCalls($admin, null);
        $repository->expects(self::once())->method('delete')->with($admin);
        $repository->expects(self::never())->method('update');

        $result = (new DeleteAdministradorUseCase($repository))->execute(new DeleteAdministradorCommand('42'));

        self::assertTrue($result->isSuccess());
    }

    public function testMissingAdministratorIsNotDeleted(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with('42')->willReturn(null);
        $repository->expects(self::never())->method('delete');

        $result = (new DeleteAdministradorUseCase($repository))->execute(new DeleteAdministradorCommand('42'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.users.messages.not_found', $result->getMessage());
    }

    public function testReportsFailureWhenAdministratorStillExists(): void
    {
        $admin = $this->admin();
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with('42')->willReturn($admin);
        $repository->expects(self::once())->method('delete')->with($admin);

        $result = (new DeleteAdministradorUseCase($repository))->execute(new DeleteAdministradorCommand('42'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.users.messages.delete_failed', $result->getMessage());
    }

    public function testReportsFailureWhenDeletionThrows(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with('42')->willReturn($this->admin());
        $repository->method('delete')->willThrowException(new \RuntimeException());

        $result = (new DeleteAdministradorUseCase($repository))->execute(new DeleteAdministradorCommand('42'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.users.messages.delete_failed', $result->getMessage());
    }

    private function admin(): Administrador
    {
        return new Administrador('42', 'Admin', 'admin@uimp.es', 'hash', new \DateTime(), false, true);
    }
}
