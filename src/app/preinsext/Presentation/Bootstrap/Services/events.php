<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\KernelEvents;
use Twig\Environment;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use Preinsext\Presentation\EventListener\UserAuditListener;
use Preinsext\Presentation\EventSubscriber\RequestContextSubscriber;
use Preinsext\Presentation\EventSubscriber\PeriodoAvailabilityWizardSubscriber;
use Preinsext\Presentation\EventSubscriber\SecurityWorkflowSubscriber;
use Preinsext\Presentation\EventSubscriber\PageTitleSubscriber;
use Preinsext\Presentation\EventSubscriber\LocaleSubscriber;
use Preinsext\Presentation\EventSubscriber\ExceptionSubscriber;

return function (ContainerConfigurator $configurator) {

    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    // -----------------------------
    // Listeners
    // -----------------------------
    $services->set(UserAuditListener::class)
        ->tag('kernel.event_listener', [
            'event'    => KernelEvents::REQUEST,
            'method'   => 'onKernelRequest',
            'priority' => 100,
        ]);

    // -----------------------------
    // Subscribers
    // -----------------------------
    $services->set(RequestContextSubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(SecurityWorkflowSubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(PeriodoAvailabilityWizardSubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(PageTitleSubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(LocaleSubscriber::class)
        ->tag('kernel.event_subscriber')
        ->arg('$defaultLocale', '%translation.default_locale%');

    $services->set(ExceptionSubscriber::class)
        ->tag('kernel.event_subscriber')
        ->arg('$logger', service('logger'))
        ->arg('$twig', service(Environment::class));
        
};
