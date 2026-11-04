<?php

namespace Backoffice\Application\Abstractions\Mail;

interface PresupuestoMailerInterface
{
    public function send(
        string $recipient,
        string $subject,
        string $html,
        string $attachmentPath,
        string $attachmentName
    ): bool;
}
