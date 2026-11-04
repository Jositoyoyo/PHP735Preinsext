<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Recibo\Listing;

use Tests\Backoffice\Unit\Application\Support\Recibo\InMemoryReciboMatriculaRepository;

use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\Service\Recibo\SolicitudReciboEligibility;
use Backoffice\Application\UseCase\Recibo\Listing\ReciboListUseCase;
use Backoffice\Domain\Entity\Recibo\ReciboMatricula;
use PHPUnit\Framework\TestCase;

class ReciboListUseCaseTest extends TestCase
{
    public function testReturnsNotFoundWhenRepositoryHasNoMatchingRequest(): void
    {
        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->expects(self::once())->method('findByCodnum')->with('abc')->willReturn(null);

        $result = (new ReciboListUseCase($repository, new InMemoryReciboMatriculaRepository(), new SolicitudReciboEligibility()))->execute('abc');

        self::assertSame(404, $result->getStatusCode());
        self::assertSame('app.solicitudes.recibos.messages.not_found', $result->getMessage());
    }

    public function testReturnsNotFoundWhenSolicitudDoesNotExist(): void
    {
        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->method('findByCodnum')->with('19')->willReturn(null);

        $result = (new ReciboListUseCase($repository, new InMemoryReciboMatriculaRepository(), new SolicitudReciboEligibility()))->execute('19');

        self::assertSame(404, $result->getStatusCode());
    }

    public function testRejectsExcludedSolicitudState(): void
    {
        $repository = $this->repository($this->solicitud('P', '2026-27', 'C1', 'DOC'));

        $result = (new ReciboListUseCase($repository, new InMemoryReciboMatriculaRepository(), new SolicitudReciboEligibility()))->execute('19');

        self::assertSame(422, $result->getStatusCode());
        self::assertSame('app.solicitudes.recibos.messages.not_eligible', $result->getMessage());
    }

    public function testRejectsIncompleteSolicitudData(): void
    {
        $repository = $this->repository($this->solicitud('A', '2026-27', '', 'DOC'));

        $result = (new ReciboListUseCase($repository, new InMemoryReciboMatriculaRepository(), new SolicitudReciboEligibility()))->execute('19');

        self::assertSame('app.solicitudes.recibos.messages.unavailable', $result->getMessage());
    }

    public function testControlsUxxiFailure(): void
    {
        $repository = $this->repository($this->solicitud('A', '2026-27', 'C1', 'DOC'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('uxxi');
        (new ReciboListUseCase($repository, new InMemoryReciboMatriculaRepository([], new \RuntimeException('uxxi')), new SolicitudReciboEligibility()))->execute('19');
    }

    public function testReturnsReceiptsAndSolicitudForTrustedCriteria(): void
    {
        $solicitud = $this->solicitud('A', '2026-27', 'C1', 'DOC');
        $repository = $this->repository($solicitud);
        $receipts = [new ReciboMatricula('R', new \DateTimeImmutable('2026-08-01'), '10', null, null, null, true)];

        $result = (new ReciboListUseCase($repository, new InMemoryReciboMatriculaRepository($receipts), new SolicitudReciboEligibility()))->execute('19');

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData('solicitud'));
        self::assertSame($receipts, $result->getData('recibos'));
    }

    private function repository(SolicitudDetailReadModel $solicitud): SolicitudDetailRepositoryInterface
    {
        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->method('findByCodnum')->with('19')->willReturn($solicitud);
        return $repository;
    }

    private function solicitud(string $state, ?string $year, ?string $course, ?string $document): SolicitudDetailReadModel
    {
        $solicitud = $this->createMock(SolicitudDetailReadModel::class);
        $solicitud->method('getEstadoPreferenciaId')->willReturn($state);
        $solicitud->method('getAnyoAcademico')->willReturn($year);
        $solicitud->method('getCursoCodalf')->willReturn($course);
        $solicitud->method('getNumeroDocumento')->willReturn($document);
        return $solicitud;
    }
}
