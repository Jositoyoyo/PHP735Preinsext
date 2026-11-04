<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Base\Shared\Contract\FileSystem\FileCheckerInterface;
use Base\Shared\Contract\FileSystem\FileStorageInterface;
use Base\Shared\Infrastructure\CommandRunner\SymfonyCommandRunner;
use Base\Shared\Infrastructure\FileSystem\LocalFileChecker;
use Base\Shared\Infrastructure\FileSystem\LocalFileStorage;
use Twig\Environment;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return function (ContainerConfigurator $configurator) {

    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    //-- controladores
    $services->instanceof(Base\Shared\Presentation\Controller\WebController::class)
        ->call('setTwig', [service(Environment::class)])
        ->call('setCsrfTokenManager', [service('security.csrf.token_manager')])
        ->call('setSession', [service('session')])
        ->call('setConfig', ['%config%'])
        ->call('setUrlGenerator', [service('routing.generator')])
        ->call('setTranslator', [service('translator')]);

    $services->instanceof(Preinsext\Presentation\Controller\BaseController::class)
        ->call('setWizardService', [service(Preinsext\Presentation\Wizard\SolicitudWizardService::class)]);

    //------------------------------------------------------------------------------
    //-- Controladores
    //------------------------------------------------------------------------------
    $services->set(Preinsext\Presentation\Controller\Error\ErrorViewController::class);
    $services->set(Preinsext\Presentation\Controller\Acceso\AccesoController::class);
    $services->set(Preinsext\Presentation\Controller\Logout\LogoutViewController::class);
    $services->set(Preinsext\Presentation\Controller\Referencia\ReferenciaController::class);
    $services->set(Preinsext\Presentation\Controller\Referencia\ReferenciaRecodarController::class);
    $services->set(Preinsext\Presentation\Controller\Home\HomeController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudDetallesController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudTipoCursoController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudNuevaController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudContinuarController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudCursoCuceController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudCursoCefeController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudDatosPersonalesController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudAlojamientoController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudDocumentationController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudRegistrarController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudResguardoController::class);
    $services->set(Preinsext\Presentation\Controller\Solicitud\SolicitudDocumentacionDescargarController::class);

    //------------------------------------------------------------------------------
    //-- Servicio de UseCase
    //------------------------------------------------------------------------------
    $services->set(Preinsext\Application\UseCase\Acceso\AccesoUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\DatosPersonales\SolicitudDatosPersonalesActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarActionUseCase::class);
    $services->set(Preinsext\Application\UseCase\Referencia\Recordar\ReferenciaRecordarUseCase::class);


    //------------------------------------------------------------------------------
    //-- Servicios aplicacion
    //------------------------------------------------------------------------------
    $services->set(Preinsext\Application\Service\PeriodoAcademico\PeriodoAcademicoAvailabilityService::class);
    $services->set(Preinsext\Application\Service\Solicitud\SolicitudDocumentacionFileValidator::class);
    $services->set(Preinsext\Application\Service\Solicitud\SolicitudDocumentacionService::class);
    $services->set(Preinsext\Application\Service\Solicitud\SolicitudViewService::class);
    $services->set(Preinsext\Application\Service\Curso\CursosCucePorMesGrouper::class);
    $services->set(Preinsext\Presentation\Pdf\DompdfWrapper::class);
    $services->set(Preinsext\Presentation\Wizard\SolicitudGetWizardState::class);
    $services->set(Preinsext\Presentation\Wizard\SolicitudWizardService::class);

    $services->set(SymfonyCommandRunner::class)
        ->arg('$timeout', '%command_runner.timeout%')
        ->arg('$workingDirectory', '%project.base_dir%')
        ->arg('$environment', null);
    $services->set(LocalFileStorage::class);
    $services->set(LocalFileChecker::class);
    $services->alias(CommandRunnerInterface::class, SymfonyCommandRunner::class);
    $services->alias(FileStorageInterface::class, LocalFileStorage::class);
    $services->alias(FileCheckerInterface::class, LocalFileChecker::class);
    $services->alias(Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService::class, Preinsext\Application\Service\PeriodoAcademico\PeriodoAcademicoAvailabilityService::class);
    $services->alias(Preinsext\Application\Abstractions\Solicitud\ISolicitudDocumentacionService::class, Preinsext\Application\Service\Solicitud\SolicitudDocumentacionService::class);
    $services->alias(
        Preinsext\Application\Abstractions\Solicitud\ISolicitudViewService::class,
        Preinsext\Application\Service\Solicitud\SolicitudViewService::class
    );


    return $services;
};
