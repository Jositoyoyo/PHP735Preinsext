<?php

namespace Preinsext\Presentation\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpFoundation\Request;
use Psr\Log\LoggerInterface;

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

        $request = $event->getRequest();
        $this->logRequest($request);
    }

    private function logRequest(Request $request): void
    {
        $ip        = $request->getClientIp() ?: 'n/a';
        $method    = $request->getMethod();
        $url       = $request->getUri();
        $time      = date('Y-m-d H:i:s');
        $userAgent = $request->headers->get('User-Agent', 'n/a');

        $message = sprintf(
            "[%s] IP: %s | URL: %s | Method: %s | User-Agent: %s",
            $time,
            $ip,
            $url,
            $method,
            $userAgent
        );

        $this->logger->info($message);
    }
}
