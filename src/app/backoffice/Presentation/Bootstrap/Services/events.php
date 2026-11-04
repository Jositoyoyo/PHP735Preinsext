<?php

use Backoffice\Presentation\EventListener\UserAuditListener;
use Backoffice\Presentation\EventSubscriber\LocaleSubscriber;
use Backoffice\Presentation\EventSubscriber\PageTitleSubscriber;
use Backoffice\Presentation\EventSubscriber\RequestContextSubscriber;
use Backoffice\Presentation\EventSubscriber\SecurityWorkflowSubscriber;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\KernelEvents;

return function (ContainerConfigurator $configurator) {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->set(UserAuditListener::class)
        ->tag('kernel.event_listener', [
            'event' => KernelEvents::REQUEST,
            'method' => 'onKernelRequest',
            'priority' => 100,
        ]);

    $services->set(RequestContextSubscriber::class)->tag('kernel.event_subscriber');
    $services->set(PageTitleSubscriber::class)->tag('kernel.event_subscriber');
    $services->set(LocaleSubscriber::class)->tag('kernel.event_subscriber')
        ->arg('$defaultLocale', '%translation.default_locale%');
    $services->set(SecurityWorkflowSubscriber::class)->tag('kernel.event_subscriber');


    return $services;
};
