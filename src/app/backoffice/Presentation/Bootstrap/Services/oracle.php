<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleConnection;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleQuery;

use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorListRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Curso\CursoDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Curso\CursoListRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoListRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudListRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaListRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\UxxiTasaQueryRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaFormChoicesRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoListRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoEnvioRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoHistoryRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudesDocumentacionRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudHistorialRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Uxxi\UxxiRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Centro\CentroRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\UxxiTipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudPreferenciasRepositoryInterface;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextAdministradores;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesCursos;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDetalles;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDocumentacion;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiPlanes;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCentros;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiTipoCurso;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUimp;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesHistorial;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesPreferencias;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasaFormChoices;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiTasas;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestos;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoDocuments;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoSends;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiRecibos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Recibo\OracleReciboMatriculaRepository;
use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;

use Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador\OracleAdministradorRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador\OracleAdministradorListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador\OracleAdministradorDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo\OraclePeriodoDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Solicitud\OracleSolicitudRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Solicitud\OracleSolicitudDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\SolicitudDocumentacion\OracleSolicitudDocumentacionRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Solicitud\OracleSolicitudListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\SolicitudHistorial\OracleSolicitudHistorialRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso\OracleCursoRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Centro\OracleCentroRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso\OracleCursoDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso\OracleCursoListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Uxxi\OracleUxxiPlanesRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleTipoCursoRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleUxxiTipoCursoRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleTipoCursoListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso\OracleTipoCursoDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\PrextUimp\OracleUimpRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\SolicitudPreferencias\OracleSolicitudPreferenciaRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa\OracleTasaRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa\OracleTasaListRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa\OracleTasaDetailRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa\OracleUxxiTasaQueryRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa\OracleTasaFormChoicesRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Transaction\OracleTransactionManager;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OraclePresupuestoRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OraclePresupuestoDocumentRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OraclePresupuestoEnvioRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OraclePresupuestoHistoryRepository;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OracleSelectablePresupuestoTasaRepository;

return function (ContainerConfigurator $configurator) {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure();

    $services->set(OracleConnection::class)
        ->arg('$config', '%config%')
        ->public();

    $services->set(OracleQuery::class)
        ->factory([service(OracleConnection::class), 'createQuery'])
        ->public();

    $services->instanceof(OracleDatabase::class)
        ->call('setConnection', [service(OracleConnection::class)])
        ->public();

    $services->set(PrextAdministradores::class);
    $services->set(PrextUxxiPlanes::class);
    $services->set(PrextCursos::class);
    $services->set(PrextCentros::class);
    $services->set(PrextPeriodos::class);
    $services->set(PrextTipocurso::class);
    $services->set(PrextUxxiTipoCurso::class);
    $services->set(PrextUimp::class);
    $services->set(PrextSolicitudes::class);
    $services->set(PrextSolicitudesCursos::class);
    $services->set(PrextSolicitudesDetalles::class);
    $services->set(PrextSolicitudesDocumentacion::class);
    $services->set(PrextSolicitudesHistorial::class);
    $services->set(PrextSolicitudesPreferencias::class);
    $services->set(PrextTasas::class);
    $services->set(PrextTasaFormChoices::class);
    $services->set(PrextUxxiTasas::class);
    $services->set(PrextPresupuestos::class);
    $services->set(PrextPresupuestoDocuments::class);
    $services->set(PrextPresupuestoSends::class);
    $services->set(PrextUxxiRecibos::class);
    $services->set(OracleReciboMatriculaRepository::class);

    $services->set(OracleAdministradorRepository::class)
        ->arg('$administradores', service(PrextAdministradores::class));

    $services->set(OracleAdministradorListRepository::class)
        ->arg('$administradores', service(PrextAdministradores::class));

    $services->set(OracleAdministradorDetailRepository::class)
        ->arg('$administradores', service(PrextAdministradores::class));

    $services->set(OracleUxxiPlanesRepository::class)
        ->arg('$planesPreins', service(PrextUxxiPlanes::class));

    $services->set(OraclePeriodoRepository::class)
        ->arg('$periodosAcademicos', service(PrextPeriodos::class));

    $services->set(OraclePeriodoListRepository::class)
        ->arg('$periodosAcademicos', service(PrextPeriodos::class));

    $services->set(OraclePeriodoDetailRepository::class)
        ->arg('$periodosAcademicos', service(PrextPeriodos::class));

    $services->set(OracleCursoRepository::class)
        ->arg('$cursos', service(PrextCursos::class));

    $services->set(OracleCentroRepository::class);

    $services->set(OracleCursoListRepository::class)
        ->arg('$cursos', service(PrextCursos::class));

    $services->set(OracleCursoDetailRepository::class)
        ->arg('$cursos', service(PrextCursos::class));

    $services->set(OracleUimpRepository::class)
        ->arg('$repository', service(PrextUimp::class));

    $services->set(OracleTipoCursoRepository::class)
        ->arg('$tiposCurso', service(PrextTipocurso::class));

    $services->set(OracleUxxiTipoCursoRepository::class);

    $services->set(OracleTipoCursoListRepository::class)
        ->arg('$tiposCurso', service(PrextTipocurso::class));

    $services->set(OracleTipoCursoDetailRepository::class)
        ->arg('$tiposCurso', service(PrextTipocurso::class));

    $services->set(OracleSolicitudRepository::class)
        ->arg('$solicitudes', service(PrextSolicitudes::class));

    $services->set(OracleSolicitudDetailRepository::class)
        ->arg('$solicitudesDetalles', service(PrextSolicitudesDetalles::class));

    $services->set(OracleSolicitudDocumentacionRepository::class)
        ->arg('$documentacion', service(PrextSolicitudesDocumentacion::class));

    $services->set(OracleSolicitudListRepository::class)
        ->arg('$solicitudesCursos', service(PrextSolicitudesCursos::class));

    $services->set(OracleSolicitudHistorialRepository::class)
        ->arg('$PrextSolicitudesHistorial', service(PrextSolicitudesHistorial::class));

    $services->set(OracleSolicitudPreferenciaRepository::class)
        ->arg('$preferencias', service(PrextSolicitudesPreferencias::class));

    $services->set(OracleTasaRepository::class);
    $services->set(OracleTasaFormChoicesRepository::class);
    $services->set(OracleTasaListRepository::class);
    $services->set(OracleTasaDetailRepository::class);
    $services->set(OracleUxxiTasaQueryRepository::class);
    $services->set(OracleTransactionManager::class);
    $services->set(OraclePresupuestoRepository::class);
    $services->set(OraclePresupuestoDocumentRepository::class);
    $services->set(OraclePresupuestoEnvioRepository::class);
    $services->set(OraclePresupuestoHistoryRepository::class);
    $services->set(OracleSelectablePresupuestoTasaRepository::class);

    $services->alias(AdministradorRepositoryInterface::class, OracleAdministradorRepository::class);
    $services->alias(AdministradorListRepositoryInterface::class, OracleAdministradorListRepository::class);
    $services->alias(AdministradorDetailRepositoryInterface::class, OracleAdministradorDetailRepository::class);
    $services->alias(UxxiRepositoryInterface::class, OracleUxxiPlanesRepository::class);
    $services->alias(CursoRepositoryInterface::class, OracleCursoRepository::class);
    $services->alias(CentroRepositoryInterface::class, OracleCentroRepository::class);
    $services->alias(CursoListRepositoryInterface::class, OracleCursoListRepository::class);
    $services->alias(CursoDetailRepositoryInterface::class, OracleCursoDetailRepository::class);
    $services->alias(PeriodoRepositoryInterface::class, OraclePeriodoRepository::class);
    $services->alias(PeriodoListRepositoryInterface::class, OraclePeriodoListRepository::class);
    $services->alias(PeriodoDetailRepositoryInterface::class, OraclePeriodoDetailRepository::class);
    $services->alias(TipoCursoRepositoryInterface::class, OracleTipoCursoRepository::class);
    $services->alias(UxxiTipoCursoRepositoryInterface::class, OracleUxxiTipoCursoRepository::class);
    $services->alias(TipoCursoListRepositoryInterface::class, OracleTipoCursoListRepository::class);
    $services->alias(TipoCursoDetailRepositoryInterface::class, OracleTipoCursoDetailRepository::class);
    $services->alias(UimpRepositoryInterface::class, OracleUimpRepository::class);
    $services->alias(SolicitudRepositoryInterface::class, OracleSolicitudRepository::class);
    $services->alias(SolicitudDetailRepositoryInterface::class, OracleSolicitudDetailRepository::class);
    $services->alias(SolicitudesDocumentacionRepositoryInterface::class, OracleSolicitudDocumentacionRepository::class);
    $services->alias(SolicitudListRepositoryInterface::class, OracleSolicitudListRepository::class);
    $services->alias(SolicitudHistorialRepositoryInterface::class, OracleSolicitudHistorialRepository::class);
    $services->alias(SolicitudPreferenciasRepositoryInterface::class, OracleSolicitudPreferenciaRepository::class);
    $services->alias(TasaRepositoryInterface::class, OracleTasaRepository::class);
    $services->alias(TasaListRepositoryInterface::class, OracleTasaListRepository::class);
    $services->alias(TasaDetailRepositoryInterface::class, OracleTasaDetailRepository::class);
    $services->alias(UxxiTasaQueryRepositoryInterface::class, OracleUxxiTasaQueryRepository::class);
    $services->alias(TasaFormChoicesRepositoryInterface::class, OracleTasaFormChoicesRepository::class);
    $services->alias(TransactionManagerInterface::class, OracleTransactionManager::class);
    $services->alias(ReciboMatriculaRepositoryInterface::class, OracleReciboMatriculaRepository::class);
    $services->alias(PresupuestoRepositoryInterface::class, OraclePresupuestoRepository::class);
    $services->alias(PresupuestoDocumentRepositoryInterface::class, OraclePresupuestoDocumentRepository::class);
    $services->alias(PresupuestoEnvioRepositoryInterface::class, OraclePresupuestoEnvioRepository::class);
    $services->alias(PresupuestoHistoryRepositoryInterface::class, OraclePresupuestoHistoryRepository::class);
    $services->alias(
        SelectablePresupuestoTasaRepositoryInterface::class,
        OracleSelectablePresupuestoTasaRepository::class
    );

    return $services;
};
