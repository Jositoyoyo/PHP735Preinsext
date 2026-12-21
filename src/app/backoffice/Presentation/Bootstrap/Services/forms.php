<?php

use Backoffice\Presentation\Form\Administrador\AdministradorProfileFormType;
use Backoffice\Presentation\Form\Administrador\AdministradorProfileFormFactory;
use Backoffice\Presentation\Form\Administrador\AdministradorFormFactory;
use Backoffice\Presentation\Form\Administrador\AdministradorFormType;
use Backoffice\Presentation\Form\Curso\CursoFormFactory;
use Backoffice\Presentation\Form\Curso\CursoFormType;
use Backoffice\Presentation\Form\Curso\CursoListFormFactory;
use Backoffice\Presentation\Form\Curso\CursoListFormType;
use Backoffice\Presentation\Form\Panel\PanelFormFactory;
use Backoffice\Presentation\Form\Panel\PanelFormType;
use Backoffice\Presentation\Form\Security\LoginFormFactory;
use Backoffice\Presentation\Form\Security\LoginFormType;
use Backoffice\Presentation\Form\Security\PasswordChangeFormFactory;
use Backoffice\Presentation\Form\Security\PasswordChangeFormType;
use Backoffice\Presentation\Form\Periodo\PeriodoFormFactory;
use Backoffice\Presentation\Form\Periodo\PeriodoFormType;
use Backoffice\Presentation\Form\Security\RecoverCredentialsFormFactory;
use Backoffice\Presentation\Form\Security\RecoverCredentialsFormType;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormFactory;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormType;
use Backoffice\Presentation\Form\Solicitud\SolicitudListFormFactory;
use Backoffice\Presentation\Form\Solicitud\SolicitudListFormType;
use Backoffice\Presentation\Form\Solicitud\SolicitudFormFactory;
use Backoffice\Presentation\Form\Solicitud\SolicitudFormType;
use Backoffice\Presentation\Form\Tasa\TasaFormFactory;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Base\Shared\Presentation\Form\MyFormType;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return function (ContainerConfigurator $configurator) {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->instanceof(MyFormType::class)
        ->call('setTranslator', [service('translator')]);

    $services->set(AdministradorProfileFormType::class);
    $services->set(AdministradorFormType::class);
    $services->set(CursoFormType::class);
    $services->set(CursoListFormType::class);
    $services->set(PanelFormType::class);
    $services->set(LoginFormType::class);
    $services->set(PasswordChangeFormType::class);
    $services->set(PeriodoFormType::class);
    $services->set(RecoverCredentialsFormType::class);
    $services->set(TipoCursoFormType::class);
    $services->set(SolicitudListFormType::class);
    $services->set(SolicitudFormType::class);
    $services->set(TasaFormType::class);

    $services->set(AdministradorProfileFormFactory::class);
    $services->set(AdministradorFormFactory::class);
    $services->set(CursoFormFactory::class);
    $services->set(CursoListFormFactory::class);
    $services->set(PanelFormFactory::class);
    $services->set(LoginFormFactory::class);
    $services->set(PasswordChangeFormFactory::class);
    $services->set(PeriodoFormFactory::class);
    $services->set(RecoverCredentialsFormFactory::class);
    $services->set(TipoCursoFormFactory::class);
    $services->set(SolicitudListFormFactory::class);
    $services->set(SolicitudFormFactory::class);
    $services->set(TasaFormFactory::class);

    return $services;
};
