<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Session\Storage\NativeSessionStorage;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services->set(NativeSessionStorage::class)
        ->arg(0, [
            'cookie_lifetime' => '%session.cookie_lifetime%',
            'gc_maxlifetime' => '%session.gc_maxlifetime%',
            'name' => '%session.name%',
            'cookie_path' => '%session.cookie_path%',
            'save_path' => '%session.save_path%',
        ]);

    $services->set(Session::class)
        ->arg(0, service(NativeSessionStorage::class))
        ->public();

    $services->alias(SessionInterface::class, Session::class)->public();
    $services->alias('session', Session::class)->public();
};
