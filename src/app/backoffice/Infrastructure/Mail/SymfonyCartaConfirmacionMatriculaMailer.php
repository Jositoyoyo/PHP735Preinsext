<?php

namespace Backoffice\Infrastructure\Mail;

use Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaMailerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class SymfonyCartaConfirmacionMatriculaMailer implements CartaConfirmacionMatriculaMailerInterface
{
    /** @var MailerInterface */
    private $mailer;
    /** @var LoggerInterface */
    private $logger;
    /** @var Address */
    private $sender;

    public function __construct(MailerInterface $mailer, LoggerInterface $logger, string $senderEmail, string $senderName = '')
    {
        $this->mailer = $mailer;
        $this->logger = $logger;
        $this->sender = new Address($senderEmail, $senderName ?: $senderEmail);
    }

    public function send(string $recipient, string $subject, string $html, string $attachmentPath, string $attachmentName): bool
    {
        try {
            $email = (new Email())
                ->from($this->sender)
                ->to($recipient)
                ->subject($subject)
                ->html($html)
                ->attachFromPath($attachmentPath, $attachmentName, 'application/pdf');
            $this->mailer->send($email);

            return true;
        } catch (\Throwable $exception) {
            $this->logger->error('Error enviando una carta de confirmacion de matricula', [
                'exception_class' => get_class($exception),
            ]);

            return false;
        }
    }
}
