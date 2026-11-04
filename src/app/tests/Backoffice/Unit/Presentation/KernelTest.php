<?php

namespace Tests\Backoffice\Unit\Presentation;

use Backoffice\Presentation\Kernel;
use Base\Shared\Application\Abstractions\ExceptionNotifierInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use RuntimeException;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Throwable;
use Twig\Environment;

class KernelTest extends TestCase
{
    public function testUnhandledExceptionNotifiesAndReturns500Response(): void
    {
        $exception = new RuntimeException('Unexpected failure');
        $notifier = $this->createMock(ExceptionNotifierInterface::class);
        $notifier->expects(self::once())
            ->method('notify')
            ->with($exception);

        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())
            ->method('render')
            ->with('@backoffice/errors/500.html.twig')
            ->willReturn('Server error');

        $response = $this->kernel($twig, $notifier)->handleException($exception);

        self::assertSame(Response::HTTP_INTERNAL_SERVER_ERROR, $response->getStatusCode());
        self::assertSame('Server error', $response->getContent());
    }

    /**
     * @dataProvider nonServerErrorProvider
     */
    public function testDoesNotNotifyForRoutingErrors(Throwable $exception, string $template, int $status): void
    {
        $notifier = $this->createMock(ExceptionNotifierInterface::class);
        $notifier->expects(self::never())->method('notify');

        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())
            ->method('render')
            ->with($template)
            ->willReturn('Routing error');

        $response = $this->kernel($twig, $notifier)->handleException($exception);

        self::assertSame($status, $response->getStatusCode());
    }

    public function nonServerErrorProvider(): array
    {
        return [
            'not found' => [
                new ResourceNotFoundException('Not found'),
                '@backoffice/errors/404.html.twig',
                Response::HTTP_NOT_FOUND,
            ],
            'method not allowed' => [
                new MethodNotAllowedException(['GET']),
                '@backoffice/errors/405.html.twig',
                Response::HTTP_METHOD_NOT_ALLOWED,
            ],
        ];
    }

    public function testVisibleUnhandledExceptionStillNotifies(): void
    {
        $exception = new RuntimeException('Visible failure');
        $notifier = $this->createMock(ExceptionNotifierInterface::class);
        $notifier->expects(self::once())
            ->method('notify')
            ->with($exception);

        $twig = $this->createMock(Environment::class);
        $twig->expects(self::never())->method('render');

        $response = $this->kernel($twig, $notifier, true)->handleException($exception);

        self::assertSame(Response::HTTP_INTERNAL_SERVER_ERROR, $response->getStatusCode());
        self::assertStringContainsString('Visible failure', (string) $response->getContent());
    }

    public function testNotificationFailureDoesNotReplace500Response(): void
    {
        $exception = new RuntimeException('Application failure');
        $notificationError = new RuntimeException('Mailer failure');

        $notifier = $this->createMock(ExceptionNotifierInterface::class);
        $notifier->expects(self::once())
            ->method('notify')
            ->with($exception)
            ->willThrowException($notificationError);

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects(self::once())
            ->method('error')
            ->with(
                '[Backoffice Kernel] Error sending exception notification',
                ['exception' => $notificationError]
            );

        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())
            ->method('render')
            ->with('@backoffice/errors/500.html.twig')
            ->willReturn('Server error');

        $response = $this->kernel($twig, $notifier, false, $logger)->handleException($exception);

        self::assertSame(Response::HTTP_INTERNAL_SERVER_ERROR, $response->getStatusCode());
        self::assertSame('Server error', $response->getContent());
    }

    private function kernel(
        Environment $twig,
        ExceptionNotifierInterface $notifier,
        bool $showErrors = false,
        ?LoggerInterface $logger = null
    ): TestableKernel {
        $container = new ContainerBuilder();
        $container->setParameter('app_show_errors', $showErrors);

        $kernel = new TestableKernel(
            $this->createMock(EventDispatcherInterface::class),
            $logger ?: $this->createMock(LoggerInterface::class),
            $twig,
            $notifier
        );
        $kernel->boot($container);

        return $kernel;
    }
}

class TestableKernel extends Kernel
{
    public function handleException(Throwable $exception): Response
    {
        return $this->handleThrowable($exception);
    }
}
