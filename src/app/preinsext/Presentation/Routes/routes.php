<?php

use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\Route;

$routes = new RouteCollection();

//------------------------------------------------------------------------------
//-- Errores 
//------------------------------------------------------------------------------
$routes->add('preinsext.error', new Route('error/{type}', ['_controller' => Preinsext\Presentation\Controller\Error\ErrorViewController::class]));

//------------------------------------------------------------------------------
//-- Index, acceso, logout, home 
//------------------------------------------------------------------------------
$routes->add('preinsext.index', (new Route('/', ['_controller' => Preinsext\Presentation\Controller\Acceso\AccesoController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.logout', new Route('logout', ['_controller' => Preinsext\Presentation\Controller\Logout\LogoutViewController::class]));
$routes->add('preinsext.home', new Route('home', ['_controller' => Preinsext\Presentation\Controller\Home\HomeController::class]));

//------------------------------------------------------------------------------
//-- referencia
//------------------------------------------------------------------------------
$routes->add('preinsext.referencia', (new Route('referencia', ['_controller' => Preinsext\Presentation\Controller\Referencia\ReferenciaController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.referencia.recordar', new Route('referencia/recordar', ['_controller' => Preinsext\Presentation\Controller\Referencia\ReferenciaRecodarController::class]));

//------------------------------------------------------------------------------
//-- Solicitud
//------------------------------------------------------------------------------
$routes->add('preinsext.solicitud.detalles', new Route('solicitud/detalles/{codnum}', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudDetallesController::class]));
$routes->add('preinsext.solicitud.nueva', new Route('solicitud/nueva', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudNuevaController::class]));
$routes->add('preinsext.solicitud.continuar', new Route('solicitud/continuar', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudContinuarController::class]));
$routes->add('preinsext.solicitud.tipo-curso', (new Route('solicitud/tipo-curso', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudTipoCursoController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.curso-cuce', (new Route('solicitud/curso-cuce', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudCursoCuceController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.curso-cefe', (new Route('solicitud/curso-cefe', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudCursoCefeController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.datos-personales', (new Route('solicitud/datos-personales', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudDatosPersonalesController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.alojamiento', (new Route('solicitud/alojamiento', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudAlojamientoController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.documentacion', (new Route('solicitud/documentacion', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudDocumentationController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.documentacion.descargar', new Route('solicitud/documentacion/descargar/{sol_codnum}/{doc_codnum}', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudDocumentacionDescargarController::class]));
$routes->add('preinsext.solicitud.registrar', (new Route('solicitud/registrar', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudRegistrarController::class]))->setMethods(['GET', 'POST']));
$routes->add('preinsext.solicitud.resguardo', (new Route('solicitud/resguardo', ['_controller' => Preinsext\Presentation\Controller\Solicitud\SolicitudResguardoController::class]))->setMethods(['GET', 'POST']));


// **MUY IMPORTANTE:** devolver la colección
return $routes;
