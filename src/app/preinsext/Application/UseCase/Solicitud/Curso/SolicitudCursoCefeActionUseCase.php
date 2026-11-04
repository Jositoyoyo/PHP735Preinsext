<?php

namespace Preinsext\Application\UseCase\Solicitud\Curso;

use Base\Shared\Application\Result\Result;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudCursoCefeActionUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var CursoRepositoryInterface */
    private $cursoRepository;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, CursoRepositoryInterface $cursoRepository)
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->cursoRepository = $cursoRepository;
    }

    public function handle(SolicitudCursoCefeCommand $command): Result
    {

        if (!$solicitud = $this->solicitudRepository->findOneByCodnum($command->getCodnum()))
        {
            return Result::invalid("common.solicitud_not_found");
        }

        if(!$solicitud->getTipoCodnum())
        {
            return Result::invalid('common.tipo_curso_no_seleccionado');
        }

        if (!$this->cursoRepository->findOneByCodnum($command->getCursoCodnum()))
        {
            return Result::invalid("common.curso_not_found");
        }

        $solicitud->setCursoCodnum($command->getCursoCodnum());
        $solicitud->resetOtraFecha();
        $solicitud->resetDatosAlojamiento();

        $this->solicitudRepository->actualizarSolicitud($solicitud);

        return Result::ok();

    }
}

