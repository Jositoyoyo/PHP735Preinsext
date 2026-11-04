<?php

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Base\Shared\Contract\FileSystem\FileStorageInterface;
use Base\Shared\Infrastructure\CommandRunner\SymfonyCommandRunner;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Application\Service\Periodo\PeriodoAcademicoSelector;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Infrastructure\Security\NativePasswordHasher;
use Backoffice\Infrastructure\Security\RandomPasswordGenerator;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Application\Abstractions\Solicitud\ISolicitudDocumentacionService;
use Preinsext\Application\Abstractions\Solicitud\ISolicitudService;
use Preinsext\Application\Service\PeriodoAcademico\PeriodoAcademicoAvailabilityService;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionService;
use Preinsext\Application\Service\Solicitud\SolicitudService;
use Preinsext\Application\Service\Solicitud\SolicitudWizardService;
use Console\Infrastructure\FileSystem\LocalFileSystemStorage;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->alias(LoggerInterface::class, 'logger');
    $services->set(LocalFileSystemStorage::class);
    $services->alias(FileStorageInterface::class, LocalFileSystemStorage::class);
    $services->instanceof(OracleDatabase::class)->lazy();

    $services->set(PeriodoAcademicoAvailabilityService::class);        
    $services->set(SolicitudService::class);
    $services->set(SolicitudDocumentacionService::class);
    $services->set(SolicitudWizardService::class);
    $services->alias(IPeriodoAcademicoAvailabilityService::class, PeriodoAcademicoAvailabilityService::class);
    $services->alias(ISolicitudService::class, SolicitudService::class);
    $services->alias(ISolicitudDocumentacionService::class, SolicitudDocumentacionService::class);

    $services->set(PeriodoAcademicoSelector::class);
    $services->set(PlanPeriodoFormatter::class);

    $services->set(RandomPasswordGenerator::class);
    $services->set(NativePasswordHasher::class);
    $services->alias(PasswordGeneratorInterface::class, RandomPasswordGenerator::class);
    $services->alias(PasswordHasherInterface::class, NativePasswordHasher::class);

    $services->set(SymfonyCommandRunner::class)
        ->arg('$timeout', null)
        ->arg('$workingDirectory', '%project.base_dir%')
        ->arg('$environment', null);
    $services->alias(CommandRunnerInterface::class, SymfonyCommandRunner::class);
};
