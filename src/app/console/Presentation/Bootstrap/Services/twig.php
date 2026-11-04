<?php

use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services->set('twig.loader', FilesystemLoader::class)
        ->arg(0, ['%twig.default_path%']);

    $services->set(TranslationExtension::class)
        ->arg(0, service('translator'));

    $twig = $services->set(Environment::class)
        ->public()
        ->arg('$loader', service('twig.loader'))
        ->arg('$options', [
            'cache' => '%twig.cache_path%',
            'debug' => '%twig.debug%',
            'auto_reload' => '%twig.auto_reload%',
        ])
        ->call('addExtension', [service(TranslationExtension::class)])
        ->call('addGlobal', ['app_public_url', '%app.public_url%']);

    $services->set('twig.extension.debug', DebugExtension::class)
        ->tag('twig.extension');
    $twig->call('addExtension', [service('twig.extension.debug')]);
};
