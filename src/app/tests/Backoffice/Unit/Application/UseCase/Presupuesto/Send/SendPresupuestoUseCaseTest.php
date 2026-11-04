<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\Send;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemorySendRepository;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\Abstractions\Document\PresupuestoDocumentStorageInterface;
use Backoffice\Application\Abstractions\Document\PresupuestoPdfGeneratorInterface;
use Backoffice\Application\Abstractions\Mail\PresupuestoEmailRendererInterface;
use Backoffice\Application\Abstractions\Mail\PresupuestoMailerInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Application\UseCase\Presupuesto\Send\SendPresupuestoUseCase;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use PHPUnit\Framework\TestCase;

class SendPresupuestoUseCaseTest extends TestCase
{
    public function testGeneratesStoresAndSendsPdf(): void
    {
        $budget = $this->issuedBudget();
        $generator = $this->createMock(PresupuestoPdfGeneratorInterface::class);
        $generator->expects(self::once())->method('generate')->willReturn(new GeneratedDocument('%PDF', 'quote.pdf'));
        $storage = $this->createMock(PresupuestoDocumentStorageInterface::class);
        $storage->expects(self::once())->method('store')->with('10', self::isInstanceOf(GeneratedDocument::class))->willReturn($this->document());
        $documents = $this->createMock(PresupuestoDocumentRepositoryInterface::class);
        $documents->expects(self::once())->method('save');
        $mailer = $this->createMock(PresupuestoMailerInterface::class);
        $mailer->expects(self::once())->method('send')->with('student@example.test', 'Quote', '<p>Quote</p>', '/private/quote.pdf', 'quote.pdf')->willReturn(true);

        $result = $this->useCase($budget, $generator, $storage, $documents, $mailer)->execute('1', 'key', null, '5');

        self::assertTrue($result->isSuccess());
    }

    public function testRepeatedKeyDoesNotRegenerateOrSend(): void
    {
        $budget = $this->issuedBudget();
        $attempts = new InMemorySendRepository();
        $generator = $this->createMock(PresupuestoPdfGeneratorInterface::class);
        $generator->expects(self::once())->method('generate')->willReturn(new GeneratedDocument('%PDF', 'quote.pdf'));
        $mailer = $this->createMock(PresupuestoMailerInterface::class);
        $mailer->expects(self::once())->method('send')->willReturn(true);
        $useCase = $this->useCase($budget, $generator, $this->storage(), $this->documents(), $mailer, $attempts);

        self::assertTrue($useCase->execute('1', 'same-key', null, '5')->isSuccess());
        self::assertTrue($useCase->execute('1', 'same-key', null, '5')->isSuccess());
    }

    public function testGeneratorFailureDoesNotSend(): void
    {
        $generator = $this->createMock(PresupuestoPdfGeneratorInterface::class);
        $generator->method('generate')->willThrowException(new \RuntimeException());
        $mailer = $this->createMock(PresupuestoMailerInterface::class);
        $mailer->expects(self::never())->method('send');

        $result = $this->useCase($this->issuedBudget(), $generator, $this->storage(), $this->documents(), $mailer)->execute('1', 'key', null, '5');

        self::assertSame('backoffice.presupuestos.messages.document_unavailable', $result->getMessage());
    }

    private function useCase(Presupuesto $budget, PresupuestoPdfGeneratorInterface $generator, PresupuestoDocumentStorageInterface $storage, PresupuestoDocumentRepositoryInterface $documents, PresupuestoMailerInterface $mailer, ?InMemorySendRepository $attempts = null): SendPresupuestoUseCase
    {
        $details = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $details->method('findByCodnum')->with('10')->willReturn(PresupuestoTestFactory::detail());
        $renderer = $this->createMock(PresupuestoEmailRendererInterface::class);
        $renderer->method('render')->willReturn(['subject' => 'Quote', 'html' => '<p>Quote</p>']);
        $budgets = new InMemoryBudgetRepository($budget);

        return new SendPresupuestoUseCase($budgets, $details, new PresupuestoPdfViewDataFactory(), $generator, $storage, $documents, $attempts ?: new InMemorySendRepository(), $renderer, $mailer, new ImmediateTransactionManager());
    }

    private function storage(): PresupuestoDocumentStorageInterface
    {
        $storage = $this->createMock(PresupuestoDocumentStorageInterface::class);
        $storage->method('store')->willReturn($this->document());
        return $storage;
    }

    private function documents(): PresupuestoDocumentRepositoryInterface
    {
        return $this->createMock(PresupuestoDocumentRepositoryInterface::class);
    }

    private function document(): PresupuestoPdf
    {
        return PresupuestoPdf::create('quote.pdf', '/private/quote.pdf', 'application/pdf', 4, hash('sha256', '%PDF'));
    }

    private function issuedBudget(): Presupuesto
    {
        $budget = PresupuestoTestFactory::draft([PresupuestoTestFactory::manualLine(null, '1')]);
        $budget->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable());
        return $budget;
    }
}
