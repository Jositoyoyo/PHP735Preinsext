<?php

namespace Preinsext\Application\Service\Solicitud;

use Preinsext\Application\Abstractions\Solicitud\ISolicitudViewService;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\SolicitudDetailRepositoryInterface;
use Preinsext\Application\ReadModel\SolicitudReadModel;
use Preinsext\Application\Service\Curso\CursosCucePorMesGrouper;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;

class SolicitudViewService implements ISolicitudViewService
{
    
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudDetailRepository;
    /** @var SolicitudesDocumentacionRepositoryInterface */
    private $solicitudDocumentacionRepository;
    /** @var TipoCursoRepositoryInterface */
    private $tipoCursoRepository;
    /** @var CursoRepositoryInterface */
    private $cursoRepository;
    /** @var CursosCucePorMesGrouper */
    private $cursosPorMesGrouper;

    public function __construct(
        SolicitudRepositoryInterface $solicitudRepository,
        SolicitudDetailRepositoryInterface $solicitudDetailRepository,
        SolicitudesDocumentacionRepositoryInterface $solicitudesDocumentacionRepository,
        TipoCursoRepositoryInterface $tipoCursoRepository,
        CursoRepositoryInterface $cursoRepository,
        CursosCucePorMesGrouper $cursosPorMesGrouper
    ) {
        $this->solicitudRepository              = $solicitudRepository;
        $this->solicitudDetailRepository        = $solicitudDetailRepository;
        $this->solicitudDocumentacionRepository = $solicitudesDocumentacionRepository;
        $this->tipoCursoRepository              = $tipoCursoRepository;
        $this->cursoRepository                  = $cursoRepository;
        $this->cursosPorMesGrouper              = $cursosPorMesGrouper;
    }

    public function getSolicitud(string $codnum): ?Solicitud
    {
        return $this->solicitudRepository->findOneByCodnum($codnum);
    }

    public function getSolicitudBorrador(string $codnum): ?Solicitud
    {
        return $this->solicitudRepository->findOneBorradorByCodnum($codnum);
    }

    public function getSolicitudDetalle(string $codnum): ?SolicitudReadModel
    {
        return $this->solicitudDetailRepository->findOneByCodnum($codnum);
    }

    public function getDatosPersonales(string $codnum, string $tipoDoc, string $numDoc): ?Solicitud
    {
        // datos de la solicitud en curso de la misma session
        if (!$solicitud = $this->solicitudRepository->findOneBorradorByCodnum($codnum)) 
        {
            return null;
        }

        // datos de la misma session
        if ($solicitud->datosPersonalesCompletado()) 
        {
            return $solicitud;
        }
        // datos de la ultima solicitud presentada en otra session anterior
        if($solicitudAnt = $this->solicitudRepository->findOneUltimaNoBorradorByTipoDocNumDoc($tipoDoc, $numDoc))
        {
            return $solicitudAnt;
        }

        return $solicitud;
    }

    public function getTipoDoc(string $codnum, string $tipeDoc): ?Documentacion
    {
        return $this->solicitudDocumentacionRepository->findOneDocumentacionByCodnumAndSolCodnum($tipeDoc, $codnum);
    }

    public function getTipoCursos(string $anyAnyaca): array
    {
        return $anyAnyaca !== '' ? $this->tipoCursoRepository->findActive($anyAnyaca) : [];
    }

    public function getTipoCurso(string $codnum)
    {
        return $this->tipoCursoRepository->findOneByCodNum($codnum);
    }

    public function getcursosCuce(string $anyAnyaca, string $tipo_codalf = '51'): array
    {
        return $this->cursoRepository->findByAnyAnyacaTipoCodalf($anyAnyaca, $tipo_codalf);
    }

    public function getCursosCefe(Solicitud $solicitud): array
    {
        $tipo = $this->tipoCursoRepository->findOneByCodNum((string) $solicitud->getTipoCodnum());
        $anyo = (string) $solicitud->getAnyAnyaca();
        if ($tipo === null || !$tipo->isActivo() || !$tipo->getTipoCodalf() || $anyo === '' || $tipo->getAnyAnyaca() !== $anyo) {
            return [];
        }

        return $this->cursoRepository->findByAnyAnyacaTipoCodalf($anyo, $tipo->getTipoCodalf());
    }

    public function getCursosPorMes(array $cursos): array
    {
        return $this->cursosPorMesGrouper->group($cursos);
    }
}
