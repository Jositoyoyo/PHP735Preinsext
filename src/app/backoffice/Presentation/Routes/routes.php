<?php

use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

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

use Backoffice\Presentation\Controller\Solicitud\SolicitudCsvExportController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudDeleteController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudFormController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudListController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudHistorialListController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudGetPdfController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudUpdateController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudAssignCursoController;
use Backoffice\Presentation\Controller\Solicitud\SolicitudDocumentoDownloadController;
use Backoffice\Presentation\Controller\Recibo\ReciboGenerateCartaController;
use Backoffice\Presentation\Controller\Recibo\ReciboListController;
use Backoffice\Presentation\Controller\Recibo\ReciboSendCartaController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoOverviewController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoCreateDraftController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoDetailController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoUpdateController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoCancelDraftController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoCreateRevisionController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoIssueController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoUnlockController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoSendController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoPdfController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoPdfPreviewController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoHistoryController;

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
use Backoffice\Presentation\Controller\Tasa\TasaDeleteController;
use Backoffice\Presentation\Controller\Tasa\TasaDetailController;
use Backoffice\Presentation\Controller\Tasa\TasaCreateFormController;
use Backoffice\Presentation\Controller\Tasa\TasaEditFormController;
use Backoffice\Presentation\Controller\Tasa\TasaImportFromUxxiController;
use Backoffice\Presentation\Controller\Tasa\TasaImportFromUxxiFormController;
use Backoffice\Presentation\Controller\Tasa\TasaListController;

$routes = new RouteCollection();

// Security
$indexRoute = new Route('/', ['_controller' => AdministradorLoginFormController::class]);
$indexRoute->setMethods(['GET', 'POST']);
$routes->add('index', $indexRoute);

$loginRecoverRoute = new Route('/recuperar-credenciales', ['_controller' => AdministradorLoginRecoverCredentialsFormController::class]);
$loginRecoverRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/recuperar-credenciales', $loginRecoverRoute);

$passwordNuevoRoute = new Route('/password/nuevo', ['_controller' => AdministradorPasswordChangeFormController::class]);
$passwordNuevoRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/password/nuevo', $passwordNuevoRoute);

$logoutRoute = new Route('/salir', ['_controller' => AdministradorLogoutController::class]);
$logoutRoute->setMethods(['GET']);
$routes->add('backoffice/salir', $logoutRoute);

// Panel
$panelRoute = new Route('/panel', ['_controller' => PanelViewController::class, 'locale' => 'page.panel']);
$panelRoute->setMethods(['GET']);
$routes->add('backoffice/panel', $panelRoute);

$panelPeriodoSelectRoute = new Route('/panel/periodo-seleccionar', ['_controller' => PanelPeriodoSelectController::class]);
$panelPeriodoSelectRoute->setMethods(['POST']);
$routes->add('backoffice/panel/periodo-seleccionar', $panelPeriodoSelectRoute);

// Solicitudes
$solicitudListRoute = new Route('/solicitudes', ['_controller' => SolicitudListController::class, 'locale' => 'page.solicitudes']);
$solicitudListRoute->setMethods(['GET']);
$routes->add('backoffice/solicitudes', $solicitudListRoute);

$solicitudCsvExportRoute = new Route('/solicitudes/exportar-csv', ['_controller' => SolicitudCsvExportController::class]);
$solicitudCsvExportRoute->setMethods(['GET']);
$routes->add('backoffice/solicitudes/exportar_csv', $solicitudCsvExportRoute);

$solicitudDetailRoute = new Route('/solicitudes/{codnum}', ['_controller' => SolicitudFormController::class, 'locale' => 'page.solicitud_gestion']);
$solicitudDetailRoute->setMethods(['GET']);
$solicitudDetailRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/solicitudes/gestionar', $solicitudDetailRoute);

$solicitudUpdateRoute = new Route('/solicitudes/{codnum}/preferencias', ['_controller' => SolicitudUpdateController::class]);
$solicitudUpdateRoute->setMethods(['POST']);
$solicitudUpdateRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/solicitudes/preferencias/actualizar', $solicitudUpdateRoute);

$solicitudAssignCursoRoute = new Route('/solicitudes/{codnum}/curso', ['_controller' => SolicitudAssignCursoController::class]);
$solicitudAssignCursoRoute->setMethods(['POST']);
$solicitudAssignCursoRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/solicitudes/curso/asignar', $solicitudAssignCursoRoute);

$solicitudLogRoute = new Route('/solicitudes/{codnum}/historial', ['_controller' => SolicitudHistorialListController::class]);
$solicitudLogRoute->setMethods(['GET']);
$solicitudLogRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/solicitudes/historial', $solicitudLogRoute);

$solicitudPdfRoute = new Route('/solicitudes/{codnum}/pdf', ['_controller' => SolicitudGetPdfController::class]);
$solicitudPdfRoute->setMethods(['GET']);
$solicitudPdfRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/solicitudes/pdf', $solicitudPdfRoute);

$solicitudDeleteRoute = new Route('/solicitudes/{codnum}/eliminar', ['_controller' => SolicitudDeleteController::class]);
$solicitudDeleteRoute->setMethods(['POST']);
$solicitudDeleteRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/solicitudes/eliminar', $solicitudDeleteRoute);

//recibos de una solicitud
$solicitudReciboCartaRoute = new Route('/solicitudes/{solicitudId}/recibos/carta', ['_controller' => ReciboGenerateCartaController::class]);
$solicitudReciboCartaRoute->setMethods(['GET'])->setRequirement('solicitudId', '\d+');
$routes->add('backoffice/solicitudes/recibos/carta', $solicitudReciboCartaRoute);

$solicitudReciboCartaSendRoute = new Route('/solicitudes/{solicitudId}/recibos/carta/enviar', ['_controller' => ReciboSendCartaController::class]);
$solicitudReciboCartaSendRoute->setMethods(['POST'])->setRequirement('solicitudId', '\d+');
$routes->add('backoffice/solicitudes/recibos/carta/enviar', $solicitudReciboCartaSendRoute);

$solicitudRecibosRoute = new Route('/solicitudes/{solicitudId}/recibos', ['_controller' => ReciboListController::class, 'locale' => 'page.solicitud_recibos']);
$solicitudRecibosRoute->setMethods(['GET'])->setRequirement('solicitudId', '\d+');
$routes->add('backoffice/solicitudes/recibos', $solicitudRecibosRoute);

//documentos, descargar
$documentoDescargarRoute = new Route('/solicitudes/documento/descargar/{sol_codnum}/{doc_codnum}', ['_controller' => SolicitudDocumentoDownloadController::class]);
$documentoDescargarRoute->setMethods(['GET']);
$documentoDescargarRoute->setRequirement('sol_codnum', '\d+');
$documentoDescargarRoute->setRequirement('doc_codnum', '\d+');
$routes->add('backoffice/solicitudes/documento/descargar', $documentoDescargarRoute);

// Presupuestos
$presupuestoOverviewRoute = new Route('/solicitudes/{solicitudId}/presupuesto', ['_controller' => PresupuestoOverviewController::class]);
$presupuestoOverviewRoute->setMethods(['GET'])->setRequirement('solicitudId', '\d+');
$routes->add('backoffice/presupuestos/solicitud', $presupuestoOverviewRoute);

$presupuestoCreateRoute = new Route('/solicitudes/{solicitudId}/presupuesto/borrador', ['_controller' => PresupuestoCreateDraftController::class]);
$presupuestoCreateRoute->setMethods(['POST'])->setRequirement('solicitudId', '\d+');
$routes->add('backoffice/presupuestos/crear', $presupuestoCreateRoute);

$presupuestoDetailRoute = new Route('/presupuestos/{id}', ['_controller' => PresupuestoDetailController::class]);
$presupuestoDetailRoute->setMethods(['GET'])->setRequirement('id', '\d+');
$routes->add('backoffice/presupuestos/ver', $presupuestoDetailRoute);

$presupuestoUpdateRoute = new Route('/presupuestos/{id}/actualizar', ['_controller' => PresupuestoUpdateController::class]);
$presupuestoUpdateRoute->setMethods(['POST'])->setRequirement('id', '\d+');
$routes->add('backoffice/presupuestos/actualizar', $presupuestoUpdateRoute);

foreach ([
    'emitir' => PresupuestoIssueController::class,
    'desbloquear' => PresupuestoUnlockController::class,
    'anular' => PresupuestoCancelDraftController::class,
    'revision' => PresupuestoCreateRevisionController::class,
    'enviar' => PresupuestoSendController::class,
] as $path => $controller) {
    $route = new Route('/presupuestos/{id}/' . $path, ['_controller' => $controller]);
    $route->setMethods(['POST'])->setRequirement('id', '\d+');
    $routes->add('backoffice/presupuestos/' . $path, $route);
}

$presupuestoPdfRoute = new Route('/presupuestos/{id}/pdf', ['_controller' => PresupuestoPdfController::class]);
$presupuestoPdfRoute->setMethods(['GET'])->setRequirement('id', '\d+');
$routes->add('backoffice/presupuestos/pdf', $presupuestoPdfRoute);

$presupuestoPdfPreviewRoute = new Route('/presupuestos/{id}/pdf/previsualizar', ['_controller' => PresupuestoPdfPreviewController::class]);
$presupuestoPdfPreviewRoute->setMethods(['GET'])->setRequirement('id', '\d+');
$routes->add('backoffice/presupuestos/pdf-preview', $presupuestoPdfPreviewRoute);

$presupuestoHistoryRoute = new Route('/solicitudes/{solicitudId}/presupuestos/historial', ['_controller' => PresupuestoHistoryController::class]);
$presupuestoHistoryRoute->setMethods(['GET'])->setRequirement('solicitudId', '\d+');
$routes->add('backoffice/presupuestos/historial', $presupuestoHistoryRoute);

// Admin profile
$adminProfileRoute = new Route('/perfil', ['_controller' => AdministradorProfileFormController::class, 'locale' => 'page.admin_profile']);
$adminProfileRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/perfil', $adminProfileRoute);

// Admin users
$adminUserListRoute = new Route('/usuarios', ['_controller' => AdministradorListController::class, 'locale' => 'page.admin_users']);
$adminUserListRoute->setMethods(['GET']);
$routes->add('backoffice/usuarios', $adminUserListRoute);

$adminUserCreateRoute = new Route('/usuarios/crear', ['_controller' => AdministradorCreateFormController::class]);
$adminUserCreateRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/usuarios/crear', $adminUserCreateRoute);

$adminUserEditRoute = new Route('/usuarios/{id}/editar', ['_controller' => AdministradorEditFormController::class]);
$adminUserEditRoute->setMethods(['GET', 'POST']);
$adminUserEditRoute->setRequirement('id', '\d+');
$routes->add('backoffice/usuarios/editar', $adminUserEditRoute);

$adminUserDeleteRoute = new Route('/usuarios/{id}/eliminar', ['_controller' => AdministradorDeleteController::class]);
$adminUserDeleteRoute->setMethods(['POST']);
$adminUserDeleteRoute->setRequirement('id', '\d+');
$routes->add('backoffice/usuarios/eliminar', $adminUserDeleteRoute);

$adminUserCredentialsRoute = new Route('/usuarios/{id}/enviar-credenciales', ['_controller' => AdministradorSendCredentialsController::class]);
$adminUserCredentialsRoute->setMethods(['POST']);
$adminUserCredentialsRoute->setRequirement('id', '\d+');
$routes->add('backoffice/usuarios/credenciales', $adminUserCredentialsRoute);

// Admin cursos
$cursoListRoute = new Route('/cursos', ['_controller' => CursoListController::class, 'locale' => 'page.admin_cursos']);
$cursoListRoute->setMethods(['GET']);
$routes->add('backoffice/cursos', $cursoListRoute);

$cursoCreateRoute = new Route('/cursos/crear', ['_controller' => CursoCreateFormController::class]);
$cursoCreateRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/cursos/crear', $cursoCreateRoute);

$cursoEditRoute = new Route('/cursos/{codnum}/editar', ['_controller' => CursoEditFormController::class]);
$cursoEditRoute->setMethods(['GET']);
$cursoEditRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/cursos/editar', $cursoEditRoute);

$cursoUpdateRoute = new Route('/cursos/{codnum}/editar', ['_controller' => CursoEditFormController::class]);
$cursoUpdateRoute->setMethods(['POST']);
$cursoUpdateRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/cursos/actualizar', $cursoUpdateRoute);

$cursoDeleteRoute = new Route('/cursos/{codnum}/eliminar', ['_controller' => CursoDeleteController::class]);
$cursoDeleteRoute->setMethods(['POST']);
$cursoDeleteRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/cursos/eliminar', $cursoDeleteRoute);

$cursoActivateRoute = new Route('/cursos/{codnum}/activar', ['_controller' => CursoToggleActiveController::class, 'action' => 'activar']);
$cursoActivateRoute->setMethods(['POST']);
$cursoActivateRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/cursos/activar', $cursoActivateRoute);

$cursoDeactivateRoute = new Route('/cursos/{codnum}/desactivar', ['_controller' => CursoToggleActiveController::class, 'action' => 'desactivar']);
$cursoDeactivateRoute->setMethods(['POST']);
$cursoDeactivateRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/cursos/desactivar', $cursoDeactivateRoute);

$cursoImportPlanesRoute = new Route('/cursos/periodo/{periodoCodnum}/importar-planes-preins', ['_controller' => CursoImportPlanesPreinsController::class]);
$cursoImportPlanesRoute->setMethods(['GET', 'POST']);
$cursoImportPlanesRoute->setRequirement('periodoCodnum', '\d+');
$routes->add('backoffice/cursos/importar_planes_preins', $cursoImportPlanesRoute);

// Admin tasas
$tasaListRoute = new Route('/tasas', ['_controller' => TasaListController::class, 'locale' => 'page.admin_tasas']);
$tasaListRoute->setMethods(['GET']);
$routes->add('backoffice/tasas', $tasaListRoute);

$tasaCreateRoute = new Route('/tasas/crear', ['_controller' => TasaCreateFormController::class]);
$tasaCreateRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/tasas/crear', $tasaCreateRoute);

$tasaImportFormRoute = new Route('/tasas/importar', ['_controller' => TasaImportFromUxxiFormController::class]);
$tasaImportFormRoute->setMethods(['GET']);
$routes->add('backoffice/tasas/importar', $tasaImportFormRoute);

$tasaImportRoute = new Route('/tasas/importar-uxxi', ['_controller' => TasaImportFromUxxiController::class]);
$tasaImportRoute->setMethods(['POST']);
$routes->add('backoffice/tasas/importar_uxxi', $tasaImportRoute);

$tasaDetailRoute = new Route('/tasas/{id}', ['_controller' => TasaDetailController::class]);
$tasaDetailRoute->setMethods(['GET']);
$tasaDetailRoute->setRequirement('id', '\d+');
$routes->add('backoffice/tasas/ver', $tasaDetailRoute);

$tasaEditRoute = new Route('/tasas/{id}/editar', ['_controller' => TasaEditFormController::class]);
$tasaEditRoute->setMethods(['GET', 'POST']);
$tasaEditRoute->setRequirement('id', '\d+');
$routes->add('backoffice/tasas/editar', $tasaEditRoute);

$tasaDeleteRoute = new Route('/tasas/{id}/eliminar', ['_controller' => TasaDeleteController::class]);
$tasaDeleteRoute->setMethods(['POST']);
$tasaDeleteRoute->setRequirement('id', '\d+');
$routes->add('backoffice/tasas/eliminar', $tasaDeleteRoute);

// Admin tipos curso
$tipoCursoListRoute = new Route('/tipos-curso', ['_controller' => TipoCursoListController::class, 'locale' => 'page.admin_tipos_curso']);
$tipoCursoListRoute->setMethods(['GET']);
$routes->add('backoffice/tipos_curso', $tipoCursoListRoute);

$tipoCursoCreateRoute = new Route('/tipos-curso/crear', ['_controller' => TipoCreateFormController::class]);
$tipoCursoCreateRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/tipos_curso/crear', $tipoCursoCreateRoute);

$tipoCursoEditRoute = new Route('/tipos-curso/{codnum}/editar', ['_controller' => TipoEditFormController::class]);
$tipoCursoEditRoute->setMethods(['GET', 'POST']);
$tipoCursoEditRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/tipos_curso/editar', $tipoCursoEditRoute);

$tipoCursoDeleteRoute = new Route('/tipos-curso/{codnum}/eliminar', ['_controller' => TipoCursoDeleteController::class]);
$tipoCursoDeleteRoute->setMethods(['POST']);
$tipoCursoDeleteRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/tipos_curso/eliminar', $tipoCursoDeleteRoute);

$tipoCursoActivateRoute = new Route('/tipos-curso/{codnum}/activar', ['_controller' => TipoCursoToggleActiveController::class, 'action' => 'activar']);
$tipoCursoActivateRoute->setMethods(['POST']);
$tipoCursoActivateRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/tipos_curso/activar', $tipoCursoActivateRoute);

$tipoCursoDeactivateRoute = new Route('/tipos-curso/{codnum}/desactivar', ['_controller' => TipoCursoToggleActiveController::class, 'action' => 'desactivar']);
$tipoCursoDeactivateRoute->setMethods(['POST']);
$tipoCursoDeactivateRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/tipos_curso/desactivar', $tipoCursoDeactivateRoute);

// Admin periodos
$periodoListRoute = new Route('/periodos', ['_controller' => PeriodoListController::class, 'locale' => 'page.admin_periodos']);
$periodoListRoute->setMethods(['GET']);
$routes->add('backoffice/periodos', $periodoListRoute);

$periodoCreateRoute = new Route('/periodos/crear', ['_controller' => PeriodoCreateFormController::class]);
$periodoCreateRoute->setMethods(['GET', 'POST']);
$routes->add('backoffice/periodos/crear', $periodoCreateRoute);

$periodoEditRoute = new Route('/periodos/{codnum}/editar', ['_controller' => PeriodoEditFormController::class]);
$periodoEditRoute->setMethods(['GET', 'POST']);
$periodoEditRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/periodos/editar', $periodoEditRoute);

$periodoOpenRoute = new Route('/periodos/{codnum}/abrir', ['_controller' => PeriodoOpenController::class]);
$periodoOpenRoute->setMethods(['POST']);
$periodoOpenRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/periodos/abrir', $periodoOpenRoute);

$periodoCloseRoute = new Route('/periodos/{codnum}/cerrar', ['_controller' => PeriodoCloseController::class]);
$periodoCloseRoute->setMethods(['POST']);
$periodoCloseRoute->setRequirement('codnum', '\d+');
$routes->add('backoffice/periodos/cerrar', $periodoCloseRoute);

return $routes;
