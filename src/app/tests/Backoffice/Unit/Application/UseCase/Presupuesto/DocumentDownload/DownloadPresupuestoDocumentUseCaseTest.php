<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\DocumentDownload;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\Abstractions\Document\PresupuestoPdfGeneratorInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Application\UseCase\Presupuesto\DocumentDownload\DownloadPresupuestoDocumentUseCase;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class DownloadPresupuestoDocumentUseCaseTest extends TestCase
{
    public function testGeneratesPdfInMemory(): void
    {
        $generator = $this->createMock(PresupuestoPdfGeneratorInterface::class);
        $generator->expects(self::once())->method('generate')
            ->willReturn(new GeneratedDocument('%PDF-test', 'presupuesto-17.pdf'));

        $result = $this->useCase(new PresupuestoPdfViewDataFactory(), $generator)->execute('17');

        self::assertTrue($result->isSuccess());
        self::assertSame('%PDF-test', $result->getData()->getContent());
        self::assertSame('presupuesto-17.pdf', $result->getData()->getFilename());
    }

    public function testReturnsNotFoundWhenBudgetDoesNotExist(): void
    {
        $budgets = $this->createMock(PresupuestoRepositoryInterface::class);
        $budgets->method('findById')->willReturn(null);
        $useCase = new DownloadPresupuestoDocumentUseCase(
            $budgets,
            $this->createMock(SolicitudDetailRepositoryInterface::class),
            new PresupuestoPdfViewDataFactory(),
            $this->createMock(PresupuestoPdfGeneratorInterface::class)
        );

        self::assertSame(404, $useCase->execute('17')->getStatusCode());
    }

    public function testReturnsBadRequestWhenRequestDetailDoesNotExist(): void
    {
        $budgets = $this->createMock(PresupuestoRepositoryInterface::class);
        $budgets->method('findById')->willReturn($this->issuedBudget());
        $details = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $details->method('findByCodnum')->willReturn(null);
        $useCase = new DownloadPresupuestoDocumentUseCase($budgets, $details, new PresupuestoPdfViewDataFactory(), $this->createMock(PresupuestoPdfGeneratorInterface::class));

        self::assertSame(400, $useCase->execute('17')->getStatusCode());
    }

    public function testPropagatesFactoryFailure(): void
    {
        $budget = $this->issuedBudget(true);
        $budgets = $this->createMock(PresupuestoRepositoryInterface::class);
        $budgets->method('findById')->willReturn($budget);
        $result = (new DownloadPresupuestoDocumentUseCase($budgets, $this->details(), new PresupuestoPdfViewDataFactory(), $this->createMock(PresupuestoPdfGeneratorInterface::class)))->execute('17');

        self::assertSame('backoffice.presupuestos.messages.line_invalid', $result->getMessage());
    }

    public function testTranslatesGeneratorFailure(): void
    {
        $generator = $this->createMock(PresupuestoPdfGeneratorInterface::class);
        $generator->method('generate')->willThrowException(new \RuntimeException('failed'));
        $result = $this->useCase(new PresupuestoPdfViewDataFactory(), $generator)->execute('17');

        self::assertSame('backoffice.presupuestos.messages.document_unavailable', $result->getMessage());
    }

    private function useCase(PresupuestoPdfViewDataFactory $factory, PresupuestoPdfGeneratorInterface $generator): DownloadPresupuestoDocumentUseCase
    {
        return new DownloadPresupuestoDocumentUseCase($this->budgets(), $this->details(), $factory, $generator);
    }

    private function budgets(): PresupuestoRepositoryInterface
    {
        $budgets = $this->createMock(PresupuestoRepositoryInterface::class);
        $budgets->method('findById')->willReturn($this->issuedBudget());
        return $budgets;
    }

    private function details(): SolicitudDetailRepositoryInterface
    {
        $details = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $details->method('findByCodnum')->willReturn(PresupuestoTestFactory::detail());
        return $details;
    }

    private function issuedBudget($invalid = false)
    {
        $line = $invalid
            ? PresupuestoTestFactory::classifiedLine(null, '1', 'UNKNOWN', 'Invalid', '10.00')
            : PresupuestoTestFactory::manualLine(null, '1');
        $budget = PresupuestoTestFactory::draft([$line]);
        $budget->issue('PRE-17', '1', '5', new \DateTimeImmutable());
        return $budget;
    }
}
