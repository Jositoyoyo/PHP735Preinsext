<?php

namespace Backoffice\Application\UseCase\Presupuesto\Send;

use Backoffice\Application\Abstractions\Document\PresupuestoDocumentStorageInterface;
use Backoffice\Application\Abstractions\Document\PresupuestoPdfGeneratorInterface;
use Backoffice\Application\Abstractions\Mail\PresupuestoEmailRendererInterface;
use Backoffice\Application\Abstractions\Mail\PresupuestoMailerInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoEnvioRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Backoffice\Domain\Exception\ConcurrentPresupuestoModificationException;
use Backoffice\Domain\Exception\PresupuestoNotFoundException;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SendPresupuestoUseCase
{

    private const MAX_KEY_LENGTH = 100;
    private const MAX_NOTE_LENGTH = 1000;
    private const STATUS_SENT = 'ENVIADO';
    private const STATUS_FAILED = 'FALLIDO';
    private const STATUS_UNKNOWN = 'DESCONOCIDO';

    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var SolicitudDetailRepositoryInterface */
    private $requestDetails;
    /** @var PresupuestoPdfViewDataFactory */
    private $viewDataFactory;
    /** @var PresupuestoPdfGeneratorInterface */
    private $generator;
    /** @var PresupuestoDocumentStorageInterface */
    private $storage;
    /** @var PresupuestoDocumentRepositoryInterface */
    private $documents;
    /** @var PresupuestoEnvioRepositoryInterface */
    private $attempts;
    /** @var PresupuestoEmailRendererInterface */
    private $renderer;
    /** @var PresupuestoMailerInterface */
    private $mailer;
    /** @var TransactionManagerInterface */
    private $transactions;

    public function __construct(
        PresupuestoRepositoryInterface $budgets,
        SolicitudDetailRepositoryInterface $requestDetails,
        PresupuestoPdfViewDataFactory $viewDataFactory,
        PresupuestoPdfGeneratorInterface $generator,
        PresupuestoDocumentStorageInterface $storage,
        PresupuestoDocumentRepositoryInterface $documents,
        PresupuestoEnvioRepositoryInterface $attempts,
        PresupuestoEmailRendererInterface $renderer,
        PresupuestoMailerInterface $mailer,
        TransactionManagerInterface $transactions
    ) {
        $this->budgets = $budgets;
        $this->requestDetails = $requestDetails;
        $this->viewDataFactory = $viewDataFactory;
        $this->generator = $generator;
        $this->storage = $storage;
        $this->documents = $documents;
        $this->attempts = $attempts;
        $this->renderer = $renderer;
        $this->mailer = $mailer;
        $this->transactions = $transactions;
    }

    public function execute(string $id, string $key, ?string $note, string $userId): Result
    {

        $key  = trim($key);
        $note = $this->normalizeNote($note);

        if (!$this->isValidKey($key)) 
        {
            return Result::badRequest('backoffice.presupuestos.messages.idempotency_invalid');
        }

        if ($existing = $this->attempts->findByKey($key)) 
        {
            return Result::ok($existing, 'backoffice.presupuestos.messages.send_already_processed');
        }

        $budget = $this->budgets->findById($id);
        if ($budget === null)
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        if (!$requestDetail = $this->requestDetails->findByCodnum($budget->getSolicitudId())) {
            return Result::badRequest('backoffice.presupuestos.messages.request_not_found');
        }

        $viewData = $this->viewDataFactory->create($budget, $requestDetail);
        if ($viewData->isFailure()) {
            return $viewData;
        }

        try {
            $generated = $this->generator->generate($viewData->getData());
            $document = $this->storage->store($budget->getSolicitudId(), $generated);
            $this->documents->save($budget->getId(), $budget->getVersion(), $document, new \DateTimeImmutable());
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.document_unavailable');
        }

        if (!$attemptId = $this->reserveAttempt($budget, $key, $note, $userId)) {
            return Result::error('backoffice.presupuestos.messages.send_reservation_failed');
        }

        try {
            $mail = $this->renderer->render($budget, $note);
        } catch (\Throwable $exception) {
            $this->markAttemptAsUnknownSafely($attemptId);
            return Result::error('backoffice.presupuestos.messages.send_unknown');
        }

        return $this->sendAndRecord($budget, $document, $mail, $attemptId, $userId);
    }

    private function sendAndRecord(Presupuesto $budget, PresupuestoPdf $document, array $mail, string $attemptId, string $userId): Result
    {
        try {
            
            $sent = $this->mailer->send(
                $budget->getDestinatarioEmail(),
                $mail['subject'],
                $mail['html'],
                $document->getPath(),
                $document->getFilename()
            );

            $this->recordDeliveryResult($attemptId, $budget, $sent, $userId);

            return $sent
                ? Result::ok(['id' => $attemptId, 'estado' => self::STATUS_SENT], 'backoffice.presupuestos.messages.sent')
                : Result::badRequest('backoffice.presupuestos.messages.send_failed');

        } catch (PresupuestoNotFoundException $exception) {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        } catch (ConcurrentPresupuestoModificationException $exception) {
            return Result::badRequest('backoffice.presupuestos.messages.concurrent_change');
        } catch (\Throwable $exception) {
            $this->markAttemptAsUnknownSafely($attemptId);

            return Result::error('backoffice.presupuestos.messages.send_unknown');
        }
    }

    private function normalizeNote(?string $note): ?string
    {
        $note = trim((string) $note);

        return $note === '' ? null : mb_substr($note, 0, self::MAX_NOTE_LENGTH);
    }

    private function isValidKey(string $key): bool
    {
        return $key !== '' && strlen($key) <= self::MAX_KEY_LENGTH;
    }

    private function reserveAttempt(Presupuesto $budget, string $key, ?string $note, string $userId): ?string
    {

        try {
            /** @var string $attemptId */
            $attemptId = $this->transactions->transactional(function () use (
                $budget,
                $key,
                $note,
                $userId
            ): string {
                return $this->attempts->reserve(
                    $budget->getId(),
                    $key,
                    $budget->getDestinatarioEmail(),
                    $note,
                    $userId,
                    new \DateTimeImmutable()
                );
            });

        
        } catch (\Throwable $exception) {
            $attemptId = null;
        }

        return $attemptId;
    }

    private function recordDeliveryResult(
        string $attemptId,
        Presupuesto $budget,
        bool $sent,
        string $userId
    ): void {
        $this->transactions->transactional(function () use (
            $attemptId,
            $budget,
            $sent,
            $userId
        ): void {
            $lockedBudget = $this->budgets->findByIdForUpdate($budget->getId());
            if ($lockedBudget === null) {
                throw new PresupuestoNotFoundException('Budget not found.');
            }

            if ($sent) {
                $lockedBudget->markSent($userId, new \DateTimeImmutable());
                $this->attempts->finish(
                    $attemptId,
                    self::STATUS_SENT,
                    null,
                    new \DateTimeImmutable()
                );
            } else {
                $lockedBudget->markSendError($userId, new \DateTimeImmutable());
                $this->attempts->finish(
                    $attemptId,
                    self::STATUS_FAILED,
                    'delivery_failed',
                    new \DateTimeImmutable()
                );
            }

            $this->budgets->save($lockedBudget);
        });
    }

    private function markAttemptAsUnknownSafely(string $attemptId): void
    {
        try {
            $this->transactions->transactional(function () use ($attemptId): void 
            {
                $this->attempts->finish(
                    $attemptId,
                    self::STATUS_UNKNOWN,
                    'delivery_result_unknown',
                    new \DateTimeImmutable()
                );
            });
        } catch (\Throwable $ignored) {
            // The original delivery outcome is already unknown; keep the primary error.
        }
    }
}
