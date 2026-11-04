<?php

namespace Preinsext\Application\UseCase\Solicitud\Curso;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Application\Result\Result;
use Preinsext\Application\Service\Curso\CursosCucePorMesGrouper;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudCursoCuceActionUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var CursoRepositoryInterface */
    private $cursoRepository;
    /** @var ValidatorInterface */
    private $validator; 

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, CursoRepositoryInterface $cursoRepository, ValidatorInterface $validator)
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->cursoRepository = $cursoRepository;
        $this->validator = $validator;
    }

    public function handle(SolicitudCursoCuceCommand $command): Result
    {

        if (!$solicitud = $this->solicitudRepository->findOneByCodnum($command->getSolCodnum())) 
        {
            return Result::invalid("common.solicitud_not_found");
        }

        if(!$command->getOtraFecha() && !$command->getCursoCodnum())
        {
            return Result::badRequest("common.datos_no_validos");   
        }

        if ($command->getOtraFecha() !== 'S') 
        {

            if(!$curso = $this->cursoRepository->findOneByCodnum($command->getCursoCodnum()))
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

