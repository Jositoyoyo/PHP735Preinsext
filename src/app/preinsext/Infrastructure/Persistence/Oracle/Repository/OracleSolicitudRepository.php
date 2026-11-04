<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudMapper;
use Preinsext\Domain\Entity\Solicitud;

class OracleSolicitudRepository implements SolicitudRepositoryInterface
{
    /** @var PrextSolicitudes */
    private $vprext_solicitudes;

    public function __construct(PrextSolicitudes $vprext_solicitudes)
    {
        $this->vprext_solicitudes = $vprext_solicitudes;
    }

    /**
     * Busca las solicitudes de un usuario por su tipo de documento y nÃƒÆ’Ã‚Âºmero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return Solicitud[]
     */
    public function findByTipoDocNumdoc(string $tipodoc, string $numdoc): array
    {
        $rows = $this->vprext_solicitudes->findByTipoDocNumdoc($tipodoc, $numdoc);
        return SolicitudMapper::mapRowsToEntity($rows);
    }

    /**
     * Busca la ultima solicitud que no este en estado borrador de un usuario por su tipo de documento y nÃƒÆ’Ã‚Âºmero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return Solicitud|null
     */
    public function findOneUltimaNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud
    {
        $row = $this->vprext_solicitudes->findOneUltimaNoBorradorByTipoDocNumDoc($tipodoc, $numdoc);
        return SolicitudMapper::mapRowToEntity($row);
    }

    /**
     * Busca una solicitud por su cÃƒÆ’Ã‚Â³digo numÃƒÆ’Ã‚Â©rico
     * @param string $codnum
     * @return Solicitud|null
     */
    public function findOneByCodnum(string $codnum): ?Solicitud
    {
        $row = $this->vprext_solicitudes->findOneByCodnum($codnum);
        return SolicitudMapper::mapRowToEntity($row);
    }

    /**
     * Busca una solicitud por su codnum y en estado borrador
     * @param string $codnum
     * @return Solicitud|null
     */
    public function findOneBorradorByCodnum(string $codnum): ?Solicitud
    {
        $row = $this->vprext_solicitudes->findOneBorradorByCodnum($codnum);
        return SolicitudMapper::mapRowToEntity($row);
    }


    /**
     * Busca una solicitud en estado borrador por su tipo de documento y nÃƒÆ’Ã‚Âºmero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return Solicitud|null
     */
    public function findOneBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud
    {
        $row = $this->vprext_solicitudes->findOneBorradorByTipoDocNumDoc($tipodoc, $numdoc);
        return SolicitudMapper::mapRowToEntity($row);
    }

    /**
     * Busca solicitudes que no esten en estado borrador de un usuario por su tipo de documento y nÃƒÆ’Ã‚Âºmero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return array
     */
    public function findNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        $rows = $this->vprext_solicitudes->findNoBorradorByTipoDocNumDoc($tipodoc, $numdoc);
        return SolicitudMapper::mapRowsToEntity($rows);
    }

    /**
     * busca solicitudes de un usuario por su tipo de documento, nÃƒÆ’Ã‚Âºmero de documento y su id_estado
     * @param string $tipodoc
     * @param string $numdoc
     * @param string $id_estado
     * @return array
     */
    public function findByTipoDocNumIdEstado(string $tipodoc, string $numdoc, string $id_estado): array
    {
        $rows = $this->vprext_solicitudes->findByTipoDocNumIdEstado($tipodoc, $numdoc, $id_estado);
        return SolicitudMapper::mapRowsToEntity($rows);
    }

    /**
     * Busca solicitudes en estado borrador por su tipo de documento y nuemro de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return array
     */
    public function findBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        $rows = $this->vprext_solicitudes->findBorradorByTipoDocNumDoc($tipodoc, $numdoc);
        return SolicitudMapper::mapRowsToEntity($rows);
    }

    /**
     * Inserta una nueva solicitud en la base de datos
     * @param Solicitud $solicitud
     * @return string
     */
    public function nuevaSolicitud(Solicitud $solicitud): string
    {
        return $this->vprext_solicitudes->nuevaSolicitud($solicitud);
    }

    /**
     * Actualiza una solicitud existente en la base de datos
     * @param Solicitud $solicitud
     * @return void
     */
    public function actualizarSolicitud(Solicitud $solicitud): void
    {
        $this->vprext_solicitudes->actualizarSolicitud($solicitud);
    }

    /**
     * Borra una solicitud de la base de datos por su codnum
     * @param string $codnum
     * @return void
     */
    public function borrarSolicitud(string $codnum): void
    {
        $this->vprext_solicitudes->borrarSolicitud($codnum);
    }

    /**
     * registra la solicitud en la base de datos, es decir, cambia su estado a registrada
     * @param Solicitud $solicitud
     * @return void
     */
    public function registrarSolicitud(Solicitud $solicitud): void
    {
        $this->vprext_solicitudes->registrarSolicitud($solicitud);
    }
}
