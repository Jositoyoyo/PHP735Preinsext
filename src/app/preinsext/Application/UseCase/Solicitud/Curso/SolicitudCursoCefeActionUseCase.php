<?php

namespace Preinsext\Application\UseCase\Solicitud\Curso;

use Base\Shared\Application\Result\Result;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudCursoCefeActionUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var CursoRepositoryInterface */
    private $cursoRepository;
    /** @var TipoCursoRepositoryInterface */
    private $tipoCursoRepository;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, CursoRepositoryInterface $cursoRepository, TipoCursoRepositoryInterface $tipoCursoRepository)
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->cursoRepository = $cursoRepository;
        $this->tipoCursoRepository = $tipoCursoRepository;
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

        $tipo = $this->tipoCursoRepository->findOneByCodNum($solicitud->getTipoCodnum());
        $anyo = (string) $solicitud->getAnyAnyaca();
        $cursoSeleccionado = null;
        if ($tipo !== null && $tipo->isActivo() && $tipo->getTipoCodalf() && $tipo->getTipoCodalf() !== '51' && $anyo !== '' && $tipo->getAnyAnyaca() === $anyo) {
            foreach ($this->cursoRepository->findByAnyAnyacaTipoCodalf($anyo, $tipo->getTipoCodalf()) as $curso) {
                if ($curso->getCodnum() === $command->getCursoCodnum()) {
                    $cursoSeleccionado = $curso;
                    break;
                }
            }
        }
        if ($cursoSeleccionado === null) {
            return Result::badRequest('common.curso_not_found');
        }

        $solicitud->setCursoCodnum($cursoSeleccionado->getCodnum());
        $solicitud->setCursoCodalf($cursoSeleccionado->getCodalf());
        $solicitud->resetOtraFecha();
        $solicitud->resetDatosAlojamiento();

        $this->solicitudRepository->actualizarSolicitud($solicitud);

        return Result::ok($solicitud);

    }
}

