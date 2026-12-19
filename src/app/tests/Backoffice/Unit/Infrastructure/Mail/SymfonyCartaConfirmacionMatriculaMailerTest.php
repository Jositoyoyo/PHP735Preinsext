<?php

namespace Tests\Backoffice\Unit\Infrastructure\Mail;

use Backoffice\Infrastructure\Mail\SymfonyCartaConfirmacionMatriculaMailer;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\MailerInterface;

class SymfonyCartaConfirmacionMatriculaMailerTest extends TestCase
{
    /** @var string|false */
    private $attachmentPath;

    protected function setUp(): void
    {
        $this->attachmentPath = tempnam(sys_get_temp_dir(), 'preinsext-letter-');
        file_put_contents($this->attachmentPath, '%PDF-test');
    }

    protected function tearDown(): void
    {
        if (is_file($this->attachmentPath)) {
            unlink($this->attachmentPath);
        }
    }

    public function testSendsPdfAttachment(): void
    {
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::once())->method('send');

        self::assertTrue((new SymfonyCartaConfirmacionMatriculaMailer(
            $mailer,
            $this->createMock(LoggerInterface::class),
            'noreply@example.test',
            'UIMP'
        ))->send('student@example.test', 'Letter', '<p>Body</p>', $this->attachmentPath, 'letter.pdf'));
    }
}
