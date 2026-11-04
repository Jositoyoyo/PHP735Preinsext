<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Recibo\Carta;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaStorageInterface;
use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaEmailRendererInterface;
use Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaMailerInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\UseCase\Recibo\Carta\GenerateCartaConfirmacionMatriculaUseCase;
use Backoffice\Application\UseCase\Recibo\Carta\SendCartaConfirmacionMatriculaUseCase;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;

class SendCartaConfirmacionMatriculaUseCaseTest extends TestCase
{
    public function testStoresAndSendsGeneratedLetter(): void
    {
        $solicitud = $this->solicitud('student@example.test');
        $solicitudes = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $solicitudes->method('findByCodnum')->with('19')->willReturn($solicitud);
        $generator = $this->createMock(GenerateCartaConfirmacionMatriculaUseCase::class);
        $generator->expects(self::once())->method('execute')->with('19')
            ->willReturn(Result::ok(new GeneratedDocument('%PDF-test', 'letter.pdf')));
        $storage = $this->createMock(CartaConfirmacionMatriculaStorageInterface::class);
        $storage->expects(self::once())->method('store')->with('19', self::isInstanceOf(GeneratedDocument::class))
            ->willReturn('/private/cartas/19/letter.pdf');
        $renderer = $this->createMock(CartaConfirmacionMatriculaEmailRendererInterface::class);
        $renderer->expects(self::once())->method('render')->with($solicitud, 'Welcome')
            ->willReturn(['subject' => 'Letter', 'html' => '<p>Welcome</p>']);
        $mailer = $this->createMock(CartaConfirmacionMatriculaMailerInterface::class);
        $mailer->expects(self::once())->method('send')->with(
            'student@example.test', 'Letter', '<p>Welcome</p>', '/private/cartas/19/letter.pdf', 'letter.pdf'
        )->willReturn(true);

        $result = $this->useCase($solicitudes, $generator, $storage, $renderer, $mailer)
            ->execute('19', ' Welcome ');

        self::assertTrue($result->isSuccess());
        self::assertSame('app.solicitudes.recibos.messages.letter_sent', $result->getMessage());
    }

    public function testRejectsInvalidRecipientBeforeGeneratingLetter(): void
    {
        $solicitudes = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $solicitudes->method('findByCodnum')->willReturn($this->solicitud('invalid'));
        $generator = $this->createMock(GenerateCartaConfirmacionMatriculaUseCase::class);
        $generator->expects(self::never())->method('execute');

        $result = $this->useCase(
            $solicitudes,
            $generator,
            $this->createMock(CartaConfirmacionMatriculaStorageInterface::class),
            $this->createMock(CartaConfirmacionMatriculaEmailRendererInterface::class),
            $this->createMock(CartaConfirmacionMatriculaMailerInterface::class)
        )->execute('19', null);

        self::assertTrue($result->isFailure());
        self::assertSame('app.solicitudes.recibos.messages.letter_email_invalid', $result->getMessage());
    }

    public function testKeepsStoredLetterWhenTransportFails(): void
    {
        $solicitud = $this->solicitud('student@example.test');
        $solicitudes = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $solicitudes->method('findByCodnum')->willReturn($solicitud);
        $generator = $this->createMock(GenerateCartaConfirmacionMatriculaUseCase::class);
        $generator->method('execute')->willReturn(Result::ok(new GeneratedDocument('%PDF-test', 'letter.pdf')));
        $storage = $this->createMock(CartaConfirmacionMatriculaStorageInterface::class);
        $storage->expects(self::once())->method('store')->willReturn('/private/cartas/19/letter.pdf');
        $renderer = $this->createMock(CartaConfirmacionMatriculaEmailRendererInterface::class);
        $renderer->method('render')->willReturn(['subject' => 'Letter', 'html' => '<p>Welcome</p>']);
        $mailer = $this->createMock(CartaConfirmacionMatriculaMailerInterface::class);
        $mailer->method('send')->willReturn(false);

        $result = $this->useCase($solicitudes, $generator, $storage, $renderer, $mailer)
            ->execute('19', null);

        self::assertTrue($result->isFailure());
        self::assertSame('app.solicitudes.recibos.messages.letter_send_failed', $result->getMessage());
    }

    public function testDoesNotSendWhenLetterCannotBeStored(): void
    {
        $solicitud = $this->solicitud('student@example.test');
        $solicitudes = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $solicitudes->method('findByCodnum')->willReturn($solicitud);
        $generator = $this->createMock(GenerateCartaConfirmacionMatriculaUseCase::class);
        $generator->method('execute')->willReturn(Result::ok(new GeneratedDocument('%PDF-test', 'letter.pdf')));
        $storage = $this->createMock(CartaConfirmacionMatriculaStorageInterface::class);
        $storage->method('store')->willThrowException(new \RuntimeException('Disk unavailable.'));
        $mailer = $this->createMock(CartaConfirmacionMatriculaMailerInterface::class);
        $mailer->expects(self::never())->method('send');

        $result = $this->useCase(
            $solicitudes,
            $generator,
            $storage,
            $this->createMock(CartaConfirmacionMatriculaEmailRendererInterface::class),
            $mailer
        )->execute('19', null);

        self::assertTrue($result->isFailure());
        self::assertSame('app.solicitudes.recibos.messages.letter_store_failed', $result->getMessage());
    }

    private function solicitud(string $email): SolicitudDetailReadModel
    {
        $solicitud = $this->createMock(SolicitudDetailReadModel::class);
        $solicitud->method('getEmail')->willReturn($email);

        return $solicitud;
    }

    private function useCase(
        SolicitudDetailRepositoryInterface $solicitudes,
        GenerateCartaConfirmacionMatriculaUseCase $generator,
        CartaConfirmacionMatriculaStorageInterface $storage,
        CartaConfirmacionMatriculaEmailRendererInterface $renderer,
        CartaConfirmacionMatriculaMailerInterface $mailer
    ): SendCartaConfirmacionMatriculaUseCase {
        return new SendCartaConfirmacionMatriculaUseCase($solicitudes, $generator, $storage, $renderer, $mailer);
    }
}
