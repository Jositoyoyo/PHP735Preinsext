<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return function (ContainerConfigurator $configurator) {

    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    //-- fomularios
    $services->instanceof(Base\Shared\Presentation\Form\MyFormType::class)
        ->call('setTranslator', [service('translator')]);

    $services->set(Preinsext\Presentation\Form\Acceso\AccesoFormType::class);
    $services->set(Preinsext\Presentation\Form\Referencia\ReferenciaFormType::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudDatosPersonalesFormType::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudAlojamientoFormType::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudDocumentacionFormType::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudResumenFormType::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudDetallesFormType::class);

    $services->set(Preinsext\Presentation\Form\Acceso\AccesoFormFactory::class);
    $services->set(Preinsext\Presentation\Form\Referencia\ReferenciaFormFactory::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudDatosPersonalesFormFactory::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudAlojamientoFormFactory::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudDocumentacionFormFactory::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudResumenFormFactory::class);
    $services->set(Preinsext\Presentation\Form\Solicitud\SolicitudDetallesFormFactory::class);

    return $services;
};
