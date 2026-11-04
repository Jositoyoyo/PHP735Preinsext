<?php

namespace Backoffice\Presentation\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class UserAuditListener
{
    /** @var LoggerInterface */
    private $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $this->logRequest($event->getRequest());
    }

    private function logRequest(Request $request): void
    {
        $this->logger->info(sprintf(
            '[%s] IP: %s | URL: %s | Method: %s | User-Agent: %s',
            date('Y-m-d'),
            $request->getClientIp() ?: 'n/a',
            $request->getUri(),
            $request->getMethod(),
            $request->headers->get('User-Agent', 'n/a')
        ));
    }
}
