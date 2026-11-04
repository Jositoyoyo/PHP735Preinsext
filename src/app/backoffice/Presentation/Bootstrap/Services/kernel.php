<?php

use Backoffice\Presentation\Kernel;
use Base\Shared\Application\Abstractions\ExceptionNotifierInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Twig\Environment;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services->set(Kernel::class)
        ->arg('$dispatcher', service(EventDispatcherInterface::class))
        ->arg('$logger', service(LoggerInterface::class))
        ->arg('$twig', service(Environment::class))
        ->arg('$exceptionNotifier', service(ExceptionNotifierInterface::class))
        ->tag('kernel')
        ->public();
};
