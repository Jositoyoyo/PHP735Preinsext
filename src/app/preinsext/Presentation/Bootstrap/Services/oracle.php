<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\SolicitudCursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\SolicitudDetailRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\AlojamientoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\InformacionAdicionalRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\UimpRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;

use Base\Shared\Presentation\Localization\RequestStackCurrentLangProvider;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleQuery;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleConnection;

use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextAlojamientos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextInformacionAdicional;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesCursos;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDetalles;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextDocumentacion;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDocumentacion;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextUimp;

use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleAlojamientoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleCursoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleDocumentacionRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudDocumentacionRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleInformacionAdicionalRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OraclePeriodoAcademicoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudCursoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudDetailRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleTipoCursoRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;

return function (ContainerConfigurator $configurator) {

    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $services->set(OracleConnection::class)
        ->arg('$config', '%config%')
        ->public()
        ->lazy();

    $services->set(OracleQuery::class)
        ->factory([service(OracleConnection::class), 'createQuery']);

    $services->set(RequestStackCurrentLangProvider::class)
        ->arg('$defaultLang', '%translation.default_locale%');

    $services->alias(CurrentLangProviderInterface::class, RequestStackCurrentLangProvider::class)
        ->public();

    $services->instanceof(OracleDatabase::class)
        ->call('setConnection', [service(OracleConnection::class)])
        ->public();

    //------------------------------------------------------------------------------
    //-- Acceso Oracle
    //------------------------------------------------------------------------------
    $services->set(PrextAlojamientos::class);
    $services->set(PrextCursos::class);
    $services->set(PrextDocumentacion::class);
    $services->set(PrextSolicitudesDocumentacion::class);
    $services->set(PrextInformacionAdicional::class);
    $services->set(PrextPeriodos::class);
    $services->set(PrextSolicitudes::class);
    $services->set(PrextSolicitudesCursos::class);
    $services->set(PrextSolicitudesDetalles::class);
    $services->set(PrextTipocurso::class);
    $services->set(PrextUimp::class);

    //------------------------------------------------------------------------------
    //-- Repositorios
    //------------------------------------------------------------------------------
    $services->set(OracleTipoCursoRepository::class);
    $services->set(OracleSolicitudRepository::class);
    $services->set(OracleAlojamientoRepository::class);
    $services->set(OracleCursoRepository::class);
    $services->set(OracleInformacionAdicionalRepository::class);
    $services->set(OraclePeriodoAcademicoRepository::class);
    $services->set(OracleUimpRepository::class);
    $services->set(OracleDocumentacionRepository::class);
    $services->set(OracleSolicitudDocumentacionRepository::class);
    $services->set(OracleSolicitudCursoRepository::class);
    $services->set(OracleSolicitudDetailRepository::class);
    
    $services->alias(TipoCursoRepositoryInterface::class, OracleTipoCursoRepository::class);
    $services->alias(SolicitudCursoRepositoryInterface::class, OracleSolicitudCursoRepository::class);
    $services->alias(SolicitudDetailRepositoryInterface::class, OracleSolicitudDetailRepository::class);
    $services->alias(SolicitudRepositoryInterface::class, OracleSolicitudRepository::class);
    $services->alias(PeriodoAcademicoRepositoryInterface::class, OraclePeriodoAcademicoRepository::class);
    $services->alias(AlojamientoRepositoryInterface::class, OracleAlojamientoRepository::class);
    $services->alias(CursoRepositoryInterface::class, OracleCursoRepository::class);
    $services->alias(InformacionAdicionalRepositoryInterface::class, OracleInformacionAdicionalRepository::class);
    $services->alias(UimpRepositoryInterface::class, OracleUimpRepository::class);
    $services->alias(DocumentacionRepositoryInterface::class, OracleDocumentacionRepository::class);
    $services->alias(SolicitudesDocumentacionRepositoryInterface::class, OracleSolicitudDocumentacionRepository::class);
    
    return $services;
};
