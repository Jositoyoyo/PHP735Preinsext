<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Twig\Environment;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

// Controllers
use Base\Shared\Presentation\Controller\WebController;
use Backoffice\Presentation\Session\BackofficeSessionService;
use Backoffice\Presentation\Abstractions\Session\AdminSessionServiceInterface;
use Backoffice\Presentation\Security\BackofficeActionGuard;
use Backoffice\Presentation\Controller\Panel\PanelViewController;
use Backoffice\Presentation\Controller\Panel\PanelPeriodoSelectController;

use Backoffice\Presentation\Controller\Curso\CursoDeleteController;
use Backoffice\Presentation\Controller\Curso\CursoCreateFormController;
use Backoffice\Presentation\Controller\Curso\CursoEditFormController;
use Backoffice\Presentation\Controller\Curso\CursoImportPlanesPreinsController;
use Backoffice\Presentation\Controller\Curso\CursoListController;
use Backoffice\Presentation\Controller\Curso\CursoToggleActiveController;
use Backoffice\Presentation\Controller\TipoCurso\TipoCursoDeleteController;
use Backoffice\Presentation\Controller\TipoCurso\TipoCreateFormController;
use Backoffice\Presentation\Controller\TipoCurso\TipoEditFormController;
use Backoffice\Presentation\Controller\TipoCurso\TipoCursoListController;
use Backoffice\Presentation\Controller\TipoCurso\TipoCursoToggleActiveController;
use Backoffice\Presentation\Controller\Periodo\PeriodoCloseController;
use Backoffice\Presentation\Controller\Periodo\PeriodoCreateFormController;
use Backoffice\Presentation\Controller\Periodo\PeriodoEditFormController;
use Backoffice\Presentation\Controller\Periodo\PeriodoListController;
use Backoffice\Presentation\Controller\Periodo\PeriodoOpenController;

use Backoffice\Presentation\Controller\Security\AdministradorLoginFormController;
use Backoffice\Presentation\Controller\Security\AdministradorLoginRecoverCredentialsFormController;
use Backoffice\Presentation\Controller\Security\AdministradorPasswordChangeFormController;
use Backoffice\Presentation\Controller\Security\AdministradorLogoutController;

use Backoffice\Presentation\Controller\Administrador\AdministradorProfileFormController;
use Backoffice\Presentation\Controller\Administrador\AdministradorDeleteController;
use Backoffice\Presentation\Controller\Administrador\AdministradorCreateFormController;
use Backoffice\Presentation\Controller\Administrador\AdministradorEditFormController;
use Backoffice\Presentation\Controller\Administrador\AdministradorListController;
use Backoffice\Presentation\Controller\Administrador\AdministradorSendCredentialsController;

use Backoffice\Presentation\Controller\Solicitud\SolicitudCsvExportController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudFormController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudListController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudHistorialListController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudGetPdfController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudUpdateController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudAssignCursoController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudDeleteController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudDocumentoDownloadController;
use Backoffice\Presentation\Controller\Tasa\TasaDeleteController;
use Backoffice\Presentation\Controller\Tasa\TasaDetailController;
use Backoffice\Presentation\Controller\Tasa\TasaCreateFormController;
use Backoffice\Presentation\Controller\Tasa\TasaEditFormController;
use Backoffice\Presentation\Controller\Tasa\TasaImportFromUxxiController;
use Backoffice\Presentation\Controller\Tasa\TasaImportFromUxxiFormController;
use Backoffice\Presentation\Controller\Tasa\TasaListController;

use Backoffice\Presentation\Controller\Recibo\ReciboListController;
use \Backoffice\Presentation\Controller\Recibo\ReciboGenerateCartaController;
use Backoffice\Presentation\Controller\Recibo\ReciboSendCartaController;

// Use cases
use Backoffice\Application\Service\Periodo\PeriodoAcademicoSelector;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Application\Service\Solicitud\SolicitudCsvExporter;
use Backoffice\Application\Service\Solicitud\SolicitudDocumentDirectoryRemover;
use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordUseCase;
use Backoffice\Application\UseCase\Administrador\Close\CloseAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Get\GetAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Listing\ListAdministradoresUseCase;
use Backoffice\Application\UseCase\Administrador\Open\OpenAdministradorUseCase;

use Backoffice\Application\UseCase\Administrador\SendCredentials\AdministradorSendCredentialsUseCase;
use Backoffice\Application\UseCase\Administrador\Update\UpdateAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfileUseCase;

use Backoffice\Application\UseCase\Security\Login\AdministradorLoginUseCase;
use Backoffice\Application\UseCase\Security\RecoverCredentials\AdministradorRecoverCredentialsUseCase;

use Backoffice\Application\UseCase\Curso\ToggleActive\ToggleActiveCursoUseCase;
use Backoffice\Application\UseCase\Curso\Create\CreateCursoUseCase;
use Backoffice\Application\UseCase\Curso\Delete\DeleteCursoUseCase;
use Backoffice\Application\UseCase\Curso\Get\GetCursoUseCase;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use Backoffice\Application\UseCase\Curso\Truncate\TruncateCursosUseCase;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Close\CloseTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Delete\DeleteTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Get\GetTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Listing\ListTipoCursosUseCase;
use Backoffice\Application\UseCase\TipoCurso\Open\OpenTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Application\UseCase\Panel\PanelViewUseCase;
use Backoffice\Application\UseCase\Periodo\Select\PeriodoSelectUseCase;
use Backoffice\Application\UseCase\Solicitud\DocumentDownload\SolicitudDocumentoDownloadUseCase;
use Backoffice\Application\UseCase\Periodo\Close\ClosePeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Get\GetPeriodoUseCase;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsUseCase;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\SearchPlanesUseCase;
use Backoffice\Application\UseCase\Periodo\Listing\ListPeriodosUseCase;
use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Application\UseCase\Solicitud\ExportCsv\SolicitudExportCsvUseCase;
use Backoffice\Application\UseCase\Solicitud\Get\GetSolicitudGetUseCase;
use Backoffice\Application\UseCase\Solicitud\Listing\SolicitudListUseCase;
use Backoffice\Application\UseCase\Solicitud\Historial\SolicitudHistorialListUseCase;
use Backoffice\Application\UseCase\Solicitud\Update\SolicitudUpdateUseCase;
use Backoffice\Application\UseCase\Solicitud\Delete\SolicitudDeleteUseCase;
use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Application\UseCase\Recibo\Listing\ReciboListUseCase;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Delete\DeleteTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Get\GetTasaUseCase;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiUseCase;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\SearchTasasFromUxxiUseCase;
use Backoffice\Application\UseCase\Tasa\Listing\ListTasasUseCase;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaUseCase;
use Backoffice\Infrastructure\Security\NativePasswordHasher;
use Backoffice\Infrastructure\Security\RandomPasswordGenerator;

use Base\Shared\Contract\FileSystem\FileStorageInterface;
use Base\Shared\Contract\FileSystem\FileCheckerInterface;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Base\Shared\Infrastructure\CommandRunner\SymfonyCommandRunner;
use Base\Shared\Infrastructure\FileSystem\LocalFileChecker;
use Base\Shared\Infrastructure\FileSystem\LocalFileStorage;

return function (ContainerConfigurator $configurator) {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->instanceof(WebController::class)
        ->call('setTwig', [service(Environment::class)])
        ->call('setCsrfTokenManager', [service('security.csrf.token_manager')])
        ->call('setSession', [service('session')])
        ->call('setConfig', ['%config%'])
        ->call('setUrlGenerator', [service('routing.generator')])
        ->call('setTranslator', [service('translator')]);    

    // Use cases
    $services->set(AdministradorChangePasswordUseCase::class);
    $services->set(CloseAdministradorUseCase::class);
    $services->set(DeleteAdministradorUseCase::class);
    $services->set(CreateAdministradorUseCase::class);
    $services->set(GetAdministradorUseCase::class);
    $services->set(ListAdministradoresUseCase::class);
    $services->set(AdministradorLoginUseCase::class);
    $services->set(OpenAdministradorUseCase::class);
    $services->set(AdministradorRecoverCredentialsUseCase::class);
    $services->set(CreatePeriodoUseCase::class);
    $services->set(PanelViewUseCase::class);
    $services->set(PeriodoSelectUseCase::class);
    $services->set(ClosePeriodoUseCase::class);
    $services->set(SolicitudExportCsvUseCase::class);
    $services->set(GetPeriodoUseCase::class);
    $services->set(GetSolicitudGetUseCase::class);
    $services->set(ImportPlanesPreinsUseCase::class);
    $services->set(SearchPlanesUseCase::class);
    $services->set(SolicitudDocumentoDownloadUseCase::class);
    $services->set(ListPeriodosUseCase::class);
    $services->set(SolicitudListUseCase::class);
    $services->set(SolicitudHistorialListUseCase::class);
    $services->set(SolicitudUpdateUseCase::class);
    $services->set(OpenPeriodoUseCase::class);
    $services->set(AdministradorSendCredentialsUseCase::class);
    $services->set(UpdateAdministradorUseCase::class);
    $services->set(AdministradorUpdateProfileUseCase::class);
    $services->set(ToggleActiveCursoUseCase::class);
    $services->set(CreateCursoUseCase::class);
    $services->set(DeleteCursoUseCase::class);
    $services->set(GetCursoUseCase::class);
    $services->set(ListCursosUseCase::class);
    $services->set(TruncateCursosUseCase::class);
    $services->set(UpdateCursoUseCase::class);
    $services->set(CloseTipoCursoUseCase::class);
    $services->set(DeleteTipoCursoUseCase::class);
    $services->set(CreateTipoCursoUseCase::class);
    $services->set(GetTipoCursoUseCase::class);
    $services->set(ListTipoCursosUseCase::class);
    $services->set(OpenTipoCursoUseCase::class);
    $services->set(UpdateTipoCursoUseCase::class);
    $services->set(UpdatePeriodoUseCase::class);
    $services->set(SolicitudDeleteUseCase::class);
    $services->set(CreateTasaUseCase::class);
    $services->set(DeleteTasaUseCase::class);
    $services->set(GetTasaUseCase::class);
    $services->set(ImportTasasFromUxxiUseCase::class);
    $services->set(SearchTasasFromUxxiUseCase::class);
    $services->set(ListTasasUseCase::class);
    $services->set(UpdateTasaUseCase::class);
    $services->set(\Backoffice\Application\Service\Recibo\SolicitudReciboEligibility::class);
    $services->set(\Backoffice\Application\Service\Recibo\CartaConfirmacionMatriculaViewDataFactory::class);
    $services->set(ReciboListUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Recibo\Carta\GenerateCartaConfirmacionMatriculaUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Recibo\Carta\SendCartaConfirmacionMatriculaUseCase::class);
    $services->set(\Backoffice\Infrastructure\Document\TwigCartaConfirmacionMatriculaHtmlRenderer::class)
        ->arg('$wordmarkPath', '%kernel.project_dir%/app/backoffice/wwwroot/img/carta-confirmacion/uimp-wordmark.jpg')
        ->arg('$symbolPath', '%kernel.project_dir%/app/backoffice/wwwroot/img/carta-confirmacion/uimp-symbol.jpg')
        ->arg('$campusPath', '%kernel.project_dir%/app/backoffice/wwwroot/img/carta-confirmacion/campus-llamas.jpg')
        ->arg('$residencePath', '%kernel.project_dir%/app/backoffice/wwwroot/img/carta-confirmacion/residencia-llamas.jpg');
    $services->alias(\Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaHtmlRendererInterface::class, \Backoffice\Infrastructure\Document\TwigCartaConfirmacionMatriculaHtmlRenderer::class);
    $services->set(\Backoffice\Infrastructure\Document\DompdfCartaConfirmacionMatriculaGenerator::class);
    $services->alias(\Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaGeneratorInterface::class, \Backoffice\Infrastructure\Document\DompdfCartaConfirmacionMatriculaGenerator::class);
    $services->set(\Backoffice\Infrastructure\Document\LocalCartaConfirmacionMatriculaStorage::class)
        ->arg('$baseDirectory', '%carta_confirmacion_storage_dir%');
    $services->alias(
        \Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaStorageInterface::class,
        \Backoffice\Infrastructure\Document\LocalCartaConfirmacionMatriculaStorage::class
    );
    $services->set(\Backoffice\Infrastructure\Mail\TwigCartaConfirmacionMatriculaEmailRenderer::class);
    $services->alias(
        \Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaEmailRendererInterface::class,
        \Backoffice\Infrastructure\Mail\TwigCartaConfirmacionMatriculaEmailRenderer::class
    );
    $services->set(\Backoffice\Infrastructure\Mail\SymfonyCartaConfirmacionMatriculaMailer::class)
        ->arg('$mailer', service(\Symfony\Component\Mailer\MailerInterface::class))
        ->arg('$logger', service(\Psr\Log\LoggerInterface::class))
        ->arg('$senderEmail', '%mail.sender_email%')
        ->arg('$senderName', '%mail.sender_name%');
    $services->alias(
        \Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaMailerInterface::class,
        \Backoffice\Infrastructure\Mail\SymfonyCartaConfirmacionMatriculaMailer::class
    );
    // Application services
    $services->set(PeriodoAcademicoSelector::class);
    $services->set(PlanPeriodoFormatter::class);
    $services->set(SolicitudCsvExporter::class);
    $services->set(SolicitudDocumentDirectoryRemover::class);

    // Security
    $services->set(RandomPasswordGenerator::class);
    $services->set(NativePasswordHasher::class);
    $services->alias(PasswordGeneratorInterface::class, RandomPasswordGenerator::class);
    $services->alias(PasswordHasherInterface::class, NativePasswordHasher::class);

    // Command runner
    $services->set(SymfonyCommandRunner::class)
        ->arg('$timeout', null)
        ->arg('$workingDirectory', '%project.base_dir%')
        ->arg('$environment', null);
    $services->alias(CommandRunnerInterface::class, SymfonyCommandRunner::class);

    // Session
    $services->set(BackofficeSessionService::class);
    $services->alias(AdminSessionServiceInterface::class, BackofficeSessionService::class)->public();

    $services->set(BackofficeActionGuard::class)
        ->arg('$csrfTokenManager', service('security.csrf.token_manager'));

    // Controllers
    $services->set(PeriodoCloseController::class);
    $services->set(PeriodoCreateFormController::class);
    $services->set(PeriodoEditFormController::class);
    $services->set(PeriodoListController::class);
    $services->set(PeriodoOpenController::class);
    $services->set(AdministradorDeleteController::class);
    $services->set(AdministradorCreateFormController::class);
    $services->set(AdministradorEditFormController::class);
    $services->set(AdministradorListController::class);
    $services->set(AdministradorSendCredentialsController::class);
    $services->set(CursoDeleteController::class);
    $services->set(CursoCreateFormController::class);
    $services->set(CursoEditFormController::class);
    $services->set(CursoImportPlanesPreinsController::class);
    $services->set(CursoListController::class);
    $services->set(CursoToggleActiveController::class);
    $services->set(TipoCursoDeleteController::class);
    $services->set(TipoCreateFormController::class);
    $services->set(TipoEditFormController::class);
    $services->set(TipoCursoListController::class);
    $services->set(TipoCursoToggleActiveController::class);
    $services->set(PanelViewController::class);
    $services->set(PanelPeriodoSelectController::class);
    $services->set(AdministradorLoginFormController::class);
    $services->set(AdministradorLoginRecoverCredentialsFormController::class);
    $services->set(AdministradorPasswordChangeFormController::class);
    $services->set(AdministradorLogoutController::class);
    $services->set(AdministradorProfileFormController::class);
    $services->set(SolicitudCsvExportController::class);
    $services->set(SolicitudFormController::class);
    $services->set(SolicitudListController::class);
    $services->set(SolicitudHistorialListController::class);
    $services->set(SolicitudGetPdfController::class);
    $services->set(SolicitudUpdateController::class);
    $services->set(SolicitudAssignCursoController::class);
    $services->set(SolicitudDeleteController::class);
    $services->set(SolicitudDocumentoDownloadController::class);
    $services->set(AssignSolicitudCursoUseCase::class);
    $services->set(TasaDeleteController::class);
    $services->set(TasaDetailController::class);
    $services->set(TasaCreateFormController::class);
    $services->set(TasaEditFormController::class);
    $services->set(TasaImportFromUxxiController::class);
    $services->set(TasaImportFromUxxiFormController::class);
    $services->set(TasaListController::class);
    $services->set(ReciboListController::class);
    $services->set(ReciboGenerateCartaController::class);
    $services->set(ReciboSendCartaController::class);

    // Presupuestos: dominio, aplicación e infraestructura no Oracle.
    $services->set(\Backoffice\Application\UseCase\Presupuesto\CreateDraft\CreateDraftPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\Get\GetPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\UpdateDraft\UpdateDraftPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\Issue\IssuePresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\Unlock\UnlockPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\CancelDraft\CancelDraftPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\CreateRevision\CreateRevisionPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\Send\SendPresupuestoUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\DocumentDownload\DownloadPresupuestoDocumentUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\PdfPreview\PreviewPresupuestoPdfUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\History\PresupuestoHistoryUseCase::class);
    $services->set(\Backoffice\Application\UseCase\Presupuesto\SelectableTasa\ListSelectablePresupuestoTasasUseCase::class);

    $services->set(\Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory::class);
    $services->set(\Backoffice\Infrastructure\Document\TwigPresupuestoPdfHtmlRenderer::class)
        ->arg('$wordmarkPath', '%kernel.project_dir%/app/backoffice/wwwroot/img/presupuesto/uimp-wordmark.jpg')
        ->arg('$symbolPath', '%kernel.project_dir%/app/backoffice/wwwroot/img/presupuesto/uimp-symbol.jpg');
    $services->alias(
        \Backoffice\Application\Abstractions\Document\PresupuestoPdfHtmlRendererInterface::class,
        \Backoffice\Infrastructure\Document\TwigPresupuestoPdfHtmlRenderer::class
    );
    $services->set(\Backoffice\Infrastructure\Document\DompdfPresupuestoGenerator::class);
    $services->alias(
        \Backoffice\Application\Abstractions\Document\PresupuestoPdfGeneratorInterface::class,
        \Backoffice\Infrastructure\Document\DompdfPresupuestoGenerator::class
    );
    $services->set(\Backoffice\Infrastructure\Document\LocalPresupuestoDocumentStorage::class)
        ->arg('$baseDirectory', '%tmp_upload_dir%');
    $services->alias(
        \Backoffice\Application\Abstractions\Document\PresupuestoDocumentStorageInterface::class,
        \Backoffice\Infrastructure\Document\LocalPresupuestoDocumentStorage::class
    );
    $services->set(\Backoffice\Infrastructure\Mail\TwigPresupuestoEmailRenderer::class);
    $services->alias(
        \Backoffice\Application\Abstractions\Mail\PresupuestoEmailRendererInterface::class,
        \Backoffice\Infrastructure\Mail\TwigPresupuestoEmailRenderer::class
    );
    $services->set(\Backoffice\Infrastructure\Mail\SymfonyPresupuestoMailer::class)
        ->arg('$mailer', service(\Symfony\Component\Mailer\MailerInterface::class))
        ->arg('$logger', service(\Psr\Log\LoggerInterface::class))
        ->arg('$senderEmail', '%mail.sender_email%')
        ->arg('$senderName', '%mail.sender_name%');
    $services->alias(
        \Backoffice\Application\Abstractions\Mail\PresupuestoMailerInterface::class,
        \Backoffice\Infrastructure\Mail\SymfonyPresupuestoMailer::class
    );

    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoOverviewController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoCreateDraftController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoDetailController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoUpdateController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoIssueController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoUnlockController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoCancelDraftController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoCreateRevisionController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoSendController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoPdfController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoPdfPreviewController::class);
    $services->set(\Backoffice\Presentation\Controller\Presupuesto\PresupuestoHistoryController::class);


    $services->set(FileStorageInterface::class);
    $services->set(LocalFileStorage::class);
    $services->set(LocalFileChecker::class);
    $services->alias(FileStorageInterface::class, LocalFileStorage::class);
    $services->alias(FileCheckerInterface::class, LocalFileChecker::class);

    return $services;
};
