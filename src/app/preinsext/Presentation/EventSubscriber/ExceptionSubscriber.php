<?php

namespace Preinsext\Presentation\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Twig\Environment as TwigEnvironment;

class ExceptionSubscriber implements EventSubscriberInterface
{
    /** @var LoggerInterface */
    private $logger;
    /** @var TwigEnvironment */
    private $twig;

    public function __construct(LoggerInterface $logger, TwigEnvironment $twig)
    {
        $this->logger = $logger;
        $this->twig = $twig;
    }

    public function onKernelException(ExceptionEvent $event)
    {
        $exception = $event->getThrowable();

        $this->logger->critical('Database unavailable: ' . $exception->getMessage(), ['exception' => $exception]);

        $content = $this->twig->render('@preinsext/pages/maintenance/offline.html.twig');

        $response = new Response($content, 503);
        $event->setResponse($response);
    }

    public static function getSubscribedEvents()
    {
        return [
            KernelEvents::EXCEPTION => ['onKernelException', 10],
        ];
    }
}
