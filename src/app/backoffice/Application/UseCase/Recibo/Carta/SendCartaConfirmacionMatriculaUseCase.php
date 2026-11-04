<?php

namespace Backoffice\Application\UseCase\Recibo\Carta;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaStorageInterface;
use Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaEmailRendererInterface;
use Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaMailerInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SendCartaConfirmacionMatriculaUseCase
{
    private const MAX_NOTE_LENGTH = 1000;

    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudes;
    /** @var GenerateCartaConfirmacionMatriculaUseCase */
    private $generator;
    /** @var CartaConfirmacionMatriculaStorageInterface */
    private $storage;
    /** @var CartaConfirmacionMatriculaEmailRendererInterface */
    private $renderer;
    /** @var CartaConfirmacionMatriculaMailerInterface */
    private $mailer;

    public function __construct(
        SolicitudDetailRepositoryInterface $solicitudes,
        GenerateCartaConfirmacionMatriculaUseCase $generator,
        CartaConfirmacionMatriculaStorageInterface $storage,
        CartaConfirmacionMatriculaEmailRendererInterface $renderer,
        CartaConfirmacionMatriculaMailerInterface $mailer
    ) {
        $this->solicitudes = $solicitudes;
        $this->generator = $generator;
        $this->storage = $storage;
        $this->renderer = $renderer;
        $this->mailer = $mailer;
    }

    public function execute(string $solicitudId, ?string $note): Result
    {

        if (!$solicitud = $this->solicitudes->findByCodnum($solicitudId)) 
        {
            return Result::notFound('app.solicitudes.recibos.messages.not_found');
        }

        $recipient = $solicitud->getEmail();
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) 
        {
            return Result::invalid('app.solicitudes.recibos.messages.letter_email_invalid');
        }

        $generated = $this->generator->execute($solicitudId);
        if ($generated->isFailure()) {
            return $generated;
        }

        try {
            $document = $generated->getData();
            $path = $this->storage->store($solicitudId, $document);
            $mail = $this->renderer->render($solicitud, $this->normalizeNote($note));
        } catch (\Throwable $exception) {
            return Result::error('app.solicitudes.recibos.messages.letter_store_failed');
        }

        try {
            $sent = $this->mailer->send(
                $recipient,
                $mail['subject'],
                $mail['html'],
                $path,
                $document->getFilename()
            );
        } catch (\Throwable $exception) {
            $sent = false;
        }

        return $sent
            ? Result::ok(null, 'app.solicitudes.recibos.messages.letter_sent')
            : Result::error('app.solicitudes.recibos.messages.letter_send_failed');
    }

    private function normalizeNote(?string $note): ?string
    {
        $note = trim((string) $note);
        return $note === '' ? null : mb_substr($note, 0, self::MAX_NOTE_LENGTH);
    }
}
