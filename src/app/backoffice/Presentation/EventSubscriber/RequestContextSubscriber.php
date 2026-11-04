<?php

namespace Backoffice\Presentation\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\RequestContext;

class RequestContextSubscriber implements EventSubscriberInterface
{
    /** @var RequestContext */
    private $requestContext;

    public function __construct(RequestContext $requestContext)
    {
        $this->requestContext = $requestContext;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onRequest', 20],
        ];
    }

    public function onRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $this->requestContext->fromRequest($request);

        $baseUrl = $this->requestContext->getBaseUrl();
        if (strpos($baseUrl, 'backoffice.php') === false) {
            $this->requestContext->setBaseUrl($baseUrl . '/backoffice.php');
        }
    }
}
