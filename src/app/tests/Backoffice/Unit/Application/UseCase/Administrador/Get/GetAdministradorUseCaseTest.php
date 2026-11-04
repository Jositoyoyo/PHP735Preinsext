<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\Get;

use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Administrador\AdministradorDetailReadModel;
use Backoffice\Application\UseCase\Administrador\Get\GetAdministradorUseCase;
use PHPUnit\Framework\TestCase;

class GetAdministradorUseCaseTest extends TestCase
{
    public function testGetAdminReturnsDetailOrNotFound(): void
    {
        $detail = new AdministradorDetailReadModel(1, 'Admin', 'admin@uimp.es', new \DateTimeImmutable(), false, true);
        $repository = $this->createMock(AdministradorDetailRepositoryInterface::class);
        $repository->expects(self::exactly(2))
            ->method('findById')
            ->withConsecutive([1], [2])
            ->willReturnOnConsecutiveCalls($detail, null);

        $useCase = new GetAdministradorUseCase($repository);

        self::assertSame($detail, $useCase->execute(1)->getData());
        self::assertSame('backoffice.users.messages.not_found', $useCase->execute(2)->getMessage());
    }
}
