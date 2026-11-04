<?php

namespace Preinsext\Application\UseCase\Solicitud\Nueva;

use Base\Shared\Application\Result\Result;
use Base\Shared\Domain\Services\Referencia\GeneradorReferencias;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudNuevaActionUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository)
    {
        $this->solicitudRepository = $solicitudRepository;
    }

    public function handle(SolicitudNuevaCommand $command) : Result
    {

        if (empty($command->getTipodoc()) || empty($command->getNumdoc()))
        {
            return Result::invalid('common.usuario_no_encontrado');
        }

        $solicitudUltima = $this->solicitudRepository->findOneUltimaNoBorradorByTipoDocNumDoc(
            $command->getTipodoc(), 
            $command->getNumdoc()
        );

        $solicitud = Solicitud::nuevaSolicitud(
            $command->getTipodoc(),
            $command->getNumdoc(),
            $command->getAnyAnyaca(),
            $command->getIdioma(),
            $solicitudUltima ? $solicitudUltima->getReferencia() : null
        );

        $solicitudesBorrador = $this->solicitudRepository->findBorradorByTipoDocNumDoc(
            $command->getTipodoc(), 
            $command->getNumdoc()
        );

        foreach ($solicitudesBorrador as $s) 
        {
            $this->solicitudRepository->borrarSolicitud($s->getCodnum());
        }

        $codnum = $this->solicitudRepository->nuevaSolicitud($solicitud);    
        return Result::ok($codnum);

    }
}
