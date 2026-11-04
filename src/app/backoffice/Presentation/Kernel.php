<?php

namespace Backoffice\Presentation;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Throwable;
use Twig\Environment as TwigEnvironment;
use Base\Shared\Presentation\Kernel\KernelApplication;
use Base\Shared\Application\Abstractions\ExceptionNotifierInterface;

class Kernel extends KernelApplication
{

    /** @var TwigEnvironment */
    private $twig;

    /** @var ExceptionNotifierInterface */
    private $exceptionNotifier;

    public function __construct(
        EventDispatcherInterface $dispatcher,
        LoggerInterface $logger,
        TwigEnvironment $twig,
        ExceptionNotifierInterface $exceptionNotifier
    ) {
        parent::__construct($dispatcher, $logger);
        $this->twig = $twig;
        $this->exceptionNotifier = $exceptionNotifier;
    }

    /**
     * {@inheritdoc}
     */
    protected function handleThrowable(Throwable $e): Response
    {
        $this->logger->critical('[Backoffice Kernel] Unhandled exception', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        if ($e instanceof ResourceNotFoundException) {
            return new Response(
                $this->twig->render('@backoffice/errors/404.html.twig'),
                404
            );
        }

        if ($e instanceof MethodNotAllowedException) {
            return new Response(
                $this->twig->render('@backoffice/errors/405.html.twig'),
                405
            );
        }

        try {
            $this->exceptionNotifier->notify($e);
        } catch (Throwable $notificationError) {
            $this->logger->error('[Backoffice Kernel] Error sending exception notification', [
                'exception' => $notificationError,
            ]);
        }

        if ($this->container->getParameter('app_show_errors')) {
            return new Response(
                nl2br($e->getMessage() . "\n\n" . $e->getTraceAsString()),
                500
            );
        }

        return new Response(
            $this->twig->render('@backoffice/errors/500.html.twig'),
            500
        );
    }
}
