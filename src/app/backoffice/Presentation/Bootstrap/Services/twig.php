<?php

use Base\Shared\Presentation\Http\AppUrls;
use Base\Shared\Presentation\TwigExtensions\TwigExtension;
use Symfony\Bridge\Twig\AppVariable;
use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\ContainerRuntimeLoader;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service_locator;
use Backoffice\Presentation\TwigExtensions\BackofficeTwigExtension;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services->set(TwigExtension::class)
        ->autowire()
        ->arg('$config', '%config%')
        ->arg('$projectDir', '%project.base_dir%')
        ->arg('$projectEnv', '%project.environment%')
        ->arg('$csrfTokenManager', service('security.csrf.token_manager'))
        ->arg('$session', service('session'))
        ->arg('$requestStack', service(RequestStack::class))
        ->arg('$appUrls', service(AppUrls::class))
        ->tag('twig.extension');

    $services->set('twig.loader', FilesystemLoader::class)
        ->arg(0, ['%twig.default_path%'])
        ->call('addPath', ['%twig.backoffice_path%', 'backoffice'])
        ->call('addPath', [dirname((new \ReflectionClass(FormExtension::class))->getFileName()) . '/../Resources/views/Form']);

    $services->set(TranslationExtension::class)
        ->arg(0, service('translator'));

    $services->set('app.variable', AppVariable::class)
        ->call('setRequestStack', [service(RequestStack::class)]);

     // -------------------------------------------------------------------------
    // Extensiones Twig customizadas
    // -------------------------------------------------------------------------
    $services->set(BackofficeTwigExtension::class)
        ->autowire()
        ->arg('$session', service('session'))
        ->arg('$requestStack', service(RequestStack::class))
        ->tag('twig.extension');

    $twigDefinition = $services->set(Environment::class)
        ->public()
        ->arg('$loader', service('twig.loader'))
        ->arg('$options', [
            'cache' => '%twig.cache_path%',
            'debug' => '%twig.debug%',
            'auto_reload' => '%twig.auto_reload%',
        ])
        ->call('addExtension', [service(TranslationExtension::class)])
        ->call('addExtension', [service('twig.extension.routing')])
        ->call('addExtension', [service('twig.extension.form')])
        ->call('addExtension', [service(TwigExtension::class)])
        ->call('addExtension', [service(BackofficeTwigExtension::class)])
        ->call('addRuntimeLoader', [service('twig.runtime_loader')])
        ->call('addGlobal', ['app', service('app.variable')])
        ->tag('twig.environment');

    $services->set('twig.extension.debug', DebugExtension::class)
        ->tag('twig.extension');
    $twigDefinition->call('addExtension', [service('twig.extension.debug')]);

    $services->set('twig.runtime_loader', ContainerRuntimeLoader::class)
        ->args([
            service_locator([
                FormRenderer::class => service('twig.form.renderer'),
            ]),
        ]);
};
