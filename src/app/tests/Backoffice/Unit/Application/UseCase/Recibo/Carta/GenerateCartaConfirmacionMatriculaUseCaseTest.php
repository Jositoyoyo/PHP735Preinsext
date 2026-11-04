<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Recibo\Carta;

use Tests\Backoffice\Unit\Application\Support\Recibo\InMemoryReciboMatriculaRepository;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaGeneratorInterface;
use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\Service\Recibo\CartaConfirmacionMatriculaViewDataFactory;
use Backoffice\Application\Service\Recibo\SolicitudReciboEligibility;
use Backoffice\Application\UseCase\Recibo\Carta\GenerateCartaConfirmacionMatriculaUseCase;
use Backoffice\Domain\Entity\Recibo\ReciboMatricula;
use PHPUnit\Framework\TestCase;

class GenerateCartaConfirmacionMatriculaUseCaseTest extends TestCase
{
    public function testRevalidatesPaidReceiptAndGeneratesSantanderDocument(): void
    {
        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->method('findByCodnum')->willReturn($this->solicitud('Santander'));
        $generator = $this->createMock(CartaConfirmacionMatriculaGeneratorInterface::class);
        $generator->expects(self::once())
            ->method('generate')
            ->willReturn(new GeneratedDocument('PDF', 'file.pdf'));
        $useCase = $this->useCase($repository, $this->paidReceipt(), $generator);

        self::assertTrue($useCase->execute('19')->isSuccess());
    }

    public function testRejectsWhenNoReceiptExists(): void
    {
        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->method('findByCodnum')->willReturn($this->solicitud('Santander'));
        $generator = $this->createMock(CartaConfirmacionMatriculaGeneratorInterface::class);
        $generator->expects(self::never())->method('generate');

        $result = $this->useCase(
            $repository,
            null,
            $generator
        )->execute('19');

        self::assertTrue($result->isFailure());
        self::assertSame('app.solicitudes.recibos.messages.letter_unavailable', $result->getMessage());
    }

    private function useCase(
        SolicitudDetailRepositoryInterface $repository,
        ?ReciboMatricula $receipt,
        CartaConfirmacionMatriculaGeneratorInterface $generator
    ): GenerateCartaConfirmacionMatriculaUseCase {
        return new GenerateCartaConfirmacionMatriculaUseCase(
            $repository,
            new InMemoryReciboMatriculaRepository($receipt === null ? [] : [$receipt]),
            new SolicitudReciboEligibility(),
            new CartaConfirmacionMatriculaViewDataFactory(),
            $generator
        );
    }

    private function solicitud(string $centre): SolicitudDetailReadModel
    {
        $solicitud = $this->createMock(SolicitudDetailReadModel::class);
        $solicitud->method('getCodnum')->willReturn('19');
        $solicitud->method('getEstadoPreferenciaId')->willReturn('A');
        $solicitud->method('getNumeroDocumento')->willReturn('DOC');
        $solicitud->method('getNombre')->willReturn('Ana');
        $solicitud->method('getApellidos')->willReturn('Alumno');
        $solicitud->method('getCursoCodalf')->willReturn('C');
        $solicitud->method('getCursoNombreEs')->willReturn('Curso');
        $solicitud->method('getCursoFechaInicio')->willReturn(new \DateTimeImmutable('2026-07-01'));
        $solicitud->method('getCursoFechaFin')->willReturn(new \DateTimeImmutable('2026-07-15'));
        $solicitud->method('getAnyoAcademico')->willReturn('2026');
        $solicitud->method('getCursoCentro')->willReturn($centre);
        return $solicitud;
    }

    private function paidReceipt(): ReciboMatricula
    {
        return new ReciboMatricula(
            'R1',
            new \DateTimeImmutable(),
            '10',
            new \DateTimeImmutable(),
            '10',
            null,
            true
        );
    }
}
