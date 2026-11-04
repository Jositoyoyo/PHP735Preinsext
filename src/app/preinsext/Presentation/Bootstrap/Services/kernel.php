<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use Twig\Environment;
use Preinsext\Presentation\Kernel;

return static function (ContainerConfigurator $configurator): void 
{

    $services = $configurator->services();

    // -----------------------------
    // Kernel
    // -----------------------------
    $services->set(Kernel::class)
        ->arg('$dispatcher', service(EventDispatcherInterface::class))
        ->arg('$logger', service(LoggerInterface::class))
        ->arg('$twig', service(Environment::class))
        ->tag('kernel')
        ->public();

};
