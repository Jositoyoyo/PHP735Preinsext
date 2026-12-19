<?php

namespace Preinsext\Application\UseCase\Solicitud\TipoCurso;

use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;

class SolicitudTipoCursoActionUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var TipoCursoRepositoryInterface */
    private $tipoCursoRepository;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, TipoCursoRepositoryInterface $tipoCursoRepository)
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->tipoCursoRepository = $tipoCursoRepository;
    }

    public function handle(SolicitudTipoCursoCommand $command) : Result
    {
        
        if(!$solicitud = $this->solicitudRepository->findOneByCodnum($command->getCodnum()))
        {
           return Result::invalid("common.solicitud_no_encontrada");
        }

        $tipo = $this->tipoCursoRepository->findOneByCodNum($command->getTipoCodnum());
        if (!$tipo || !$tipo->isActivo() || !$solicitud->getAnyAnyaca() || $tipo->getAnyAnyaca() !== $solicitud->getAnyAnyaca())
        {
            return Result::invalid('common.tipo_curso_no_encontrado');
        }

        $solicitud->setTipoCodnum($command->getTipoCodnum());
        $solicitud->resetCurso();
        $solicitud->resetOtraFecha();
        $solicitud->resetDatosAlojamiento();

        $this->solicitudRepository->actualizarSolicitud($solicitud);
        return Result::ok($solicitud);

    }
}
