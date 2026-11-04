<?php

use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Form\FormRenderer;
use Symfony\Bridge\Twig\AppVariable;
use Symfony\Component\HttpFoundation\RequestStack;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service_locator;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\ContainerRuntimeLoader;
use Twig\Extension\DebugExtension;
use Base\Shared\Presentation\TwigExtensions\TwigExtension;
use Base\Shared\Presentation\Http\AppUrls;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Presentation\TwigExtensions\PreinsextTwigExtension;
use Preinsext\Presentation\Wizard\SolicitudWizardService;

return static function (ContainerConfigurator $configurator): void {

    $services = $configurator->services(); 

    // -------------------------------------------------------------------------
    // Mis extensiones Twig
    // -------------------------------------------------------------------------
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

    // -------------------------------------------------------------------------
    // Definir loader de Twig con namespaces
    // -------------------------------------------------------------------------
    $services->set('twig.loader', FilesystemLoader::class)
        ->arg(0, ['%twig.default_path%']) // ruta global
        ->call('addPath', ['%twig.preinsext_path%', 'preinsext'])
        ->call('addPath', [dirname((new \ReflectionClass(FormExtension::class))->getFileName()) . '/../Resources/views/Form']);

    // -------------------------------------------------------------------------
    // Extensiones Twig 
    // -------------------------------------------------------------------------
    $services->set(TranslationExtension::class)
        ->arg(0, service('translator'));

    $services->set('app.variable',  AppVariable::class)
        ->call('setRequestStack', [service(RequestStack::class)]);

    // -------------------------------------------------------------------------
    // Extensiones Twig customizadas
    // -------------------------------------------------------------------------
    $services->set(PreinsextTwigExtension::class)
        ->autowire()
        ->arg('$requestStack', service(RequestStack::class))
        ->arg('$session', service('session'))
        ->arg('$wizardService', service(SolicitudWizardService::class))
        ->arg('$periodoAcademicoAvailabilityService', service(IPeriodoAcademicoAvailabilityService::class))
        ->tag('twig.extension');

    // -------------------------------------------------------------------------
    // Servicio principal de Twig
    // -------------------------------------------------------------------------.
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
        ->call('addExtension', [service(PreinsextTwigExtension::class)])
        ->call('addRuntimeLoader', [service('twig.runtime_loader')])
        ->call('addGlobal', ['app', service('app.variable')])
        ->tag('twig.environment');

    // Solo aÃ±ade la extensiÃ³n de debug si el modo debug estÃ¡ activado.
    $services->set('twig.extension.debug', DebugExtension::class)
        ->tag('twig.extension');
    $twigDefinition->call('addExtension', [service('twig.extension.debug')]);

    // Esto permite que las extensiones carguen sus dependencias de forma "lazy".
    $services->set('twig.runtime_loader', ContainerRuntimeLoader::class)
        ->args([
            service_locator([
                FormRenderer::class => service('twig.form.renderer'),
            ])
        ]);
};
