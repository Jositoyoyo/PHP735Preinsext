<?php

namespace Preinsext\Application\UseCase\Solicitud\Curso;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Application\Result\Result;
use Preinsext\Application\Service\Curso\CursosCucePorMesGrouper;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudCursoCuceActionUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var CursoRepositoryInterface */
    private $cursoRepository;
    /** @var ValidatorInterface */
    private $validator; 
    /** @var TipoCursoRepositoryInterface */
    private $tipoCursoRepository;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, CursoRepositoryInterface $cursoRepository, ValidatorInterface $validator, TipoCursoRepositoryInterface $tipoCursoRepository)
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->cursoRepository = $cursoRepository;
        $this->validator = $validator;
        $this->tipoCursoRepository = $tipoCursoRepository;
    }

    public function handle(SolicitudCursoCuceCommand $command): Result
    {

        if (!$solicitud = $this->solicitudRepository->findOneByCodnum($command->getSolCodnum())) 
        {
            return Result::invalid("common.solicitud_not_found");
        }

        if(!$command->getOtraFecha() && !$command->getCursoCodnum())
        {
            return Result::badRequest('common.datos_no_validos', ['solicitud' => $solicitud, 'errores' => []]);
        }

        $anyo = (string) $solicitud->getAnyAnyaca();
        $tipo = $solicitud->getTipoCodnum() ? $this->tipoCursoRepository->findOneByCodNum($solicitud->getTipoCodnum()) : null;
        if ($tipo === null || !$tipo->isActivo() || $tipo->getTipoCodalf() !== '51' || $anyo === '' || $tipo->getAnyAnyaca() !== $anyo) {
            return Result::invalid('common.tipo_curso_no_encontrado');
        }

        if ($command->getOtraFecha() !== 'S') 
        {

            $curso = null;
            foreach ($this->cursoRepository->findByAnyAnyacaTipoCodalf($anyo, '51') as $item) {
                if ($item->getCodnum() === $command->getCursoCodnum()) {
                    $curso = $item;
                    break;
                }
            }
            if (!$curso)
            {
                return Result::invalid("common.curso_no_encontrado");
            }

            $solicitud->setCursoCodnum($curso->getCodnum());
            $solicitud->setCursoCodalf($curso->getCodalf());
            $solicitud->resetOtraFecha();
            $solicitud->resetDatosAlojamiento();

            $this->solicitudRepository->actualizarSolicitud($solicitud);
            return Result::ok($solicitud);

        }

        $solicitud->resetCurso();
        $solicitud->resetDatosAlojamiento();
        $solicitud->setOtraFechaCurso(
            $command->getOtraFini(), 
            $command->getOtraFfin()
        );

        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest('common.datos_no_validos', [
                'errores'   => ValidationErrorFormatter::toArray($violations),
                'solicitud' => $solicitud,
            ]);
        }
        
        $this->solicitudRepository->actualizarSolicitud($solicitud);
        return Result::ok($solicitud);


    }
}

