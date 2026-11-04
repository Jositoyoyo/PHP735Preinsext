<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\CreateDraft;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\UseCase\Presupuesto\CreateDraft\CreateDraftPresupuestoUseCase;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class CreateDraftPresupuestoUseCaseTest extends TestCase
{
    public function testCreatesEmptyDraftInsideTransactionWithoutRates(): void
    {
        $transactions = new ImmediateTransactionManager();
        $result = $this->useCase($this->solicitud('A'), new InMemoryBudgetRepository(), $transactions)->execute('10', '1');

        self::assertTrue($result->isSuccess());
        self::assertSame([], $result->getData()->getLineas());
        self::assertSame('0.00', $result->getData()->getSubtotal());
        self::assertSame('0.00', $result->getData()->getTotal());
        self::assertSame(1, $transactions->calls);
    }

    public function testRejectsMissingRequest(): void
    {
        $transactions = new ImmediateTransactionManager();
        $solicitudes = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $solicitudes->expects(self::once())->method('findByCodnum')->with('10')->willReturn(null);
        $result = $this->useCase($solicitudes, new InMemoryBudgetRepository(), $transactions)->execute('10', '1');

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.presupuestos.messages.request_not_found', $result->getMessage());
        self::assertSame(0, $transactions->calls);
    }

    public function testRejectsRequestThatIsNotAdmitted(): void
    {
        $transactions = new ImmediateTransactionManager();
        $result = $this->useCase($this->solicitud('P'), new InMemoryBudgetRepository(), $transactions)->execute('10', '1');

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.presupuestos.messages.request_not_admitted', $result->getMessage());
        self::assertSame(0, $transactions->calls);
    }

    public function testRejectsExistingDraftWithoutSavingAgain(): void
    {
        $transactions = new ImmediateTransactionManager();
        $result = $this->useCase(
            $this->solicitud('A'),
            new InMemoryBudgetRepository(PresupuestoTestFactory::draft()),
            $transactions
        )->execute('10', '1');

        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.presupuestos.messages.draft_exists', $result->getMessage());
        self::assertSame(0, $transactions->calls);
    }

    public function testEmptyDraftCannotBeIssued(): void
    {
        $result = $this->useCase($this->solicitud('A'), new InMemoryBudgetRepository(), new ImmediateTransactionManager())
            ->execute('10', '1');

        $this->expectException(InvalidPresupuestoException::class);
        $this->expectExceptionMessage('backoffice.presupuestos.messages.issue_blocked');
        $result->getData()->issue('PRE-2026-000001', '1', '1', new \DateTimeImmutable('2026-07-28 12:00:00'));
    }

    private function useCase(
        SolicitudDetailRepositoryInterface $solicitudRepository,
        PresupuestoRepositoryInterface $presupuestos,
        ImmediateTransactionManager $transactions
    ): CreateDraftPresupuestoUseCase {
        return new CreateDraftPresupuestoUseCase($solicitudRepository, $presupuestos, $transactions);
    }

    private function solicitud(string $state): SolicitudDetailRepositoryInterface
    {
        $detail = $this->createMock(SolicitudDetailReadModel::class);
        $detail->method('getCodnum')->willReturn('10');
        $detail->method('getIdEstado')->willReturn($state);
        $detail->method('getAnyoAcademico')->willReturn('2026-27');
        $detail->method('getNombreCompleto')->willReturn('Student');
        $detail->method('getEmail')->willReturn('student@example.test');
        $detail->method('getIdiomaFormulario')->willReturn('es');
        $detail->method('getCursoCodalf')->willReturn('C001');
        $detail->method('getCursoDescripcion')->willReturn('Course');
        $detail->method('getCursoTipoCodalf')->willReturn('ESP');
        $detail->method('getCursoFechaInicio')->willReturn(new \DateTimeImmutable('2026-06-27'));
        $detail->method('getCursoFechaFin')->willReturn(new \DateTimeImmutable('2026-08-21'));
        $detail->method('getAlojTipo')->willReturn('Residencia');
        $detail->method('getAlojFechaInicio')->willReturn(new \DateTimeImmutable('2026-06-27'));
        $detail->method('getAlojFechaFin')->willReturn(new \DateTimeImmutable('2026-08-21'));

        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->expects(self::once())->method('findByCodnum')->with('10')->willReturn($detail);
        return $repository;
    }
}
