<?php

namespace Backoffice\Application\Abstractions\Mail;

interface CartaConfirmacionMatriculaMailerInterface
{
    public function send(
        string $recipient,
        string $subject,
        string $html,
        string $attachmentPath,
        string $attachmentName
    ): bool;
}
