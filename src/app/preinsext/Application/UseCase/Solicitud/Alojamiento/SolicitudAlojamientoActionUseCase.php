<?php

namespace Preinsext\Application\UseCase\Solicitud\Alojamiento;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudAlojamientoActionUseCase
{
    
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var ValidatorInterface */
    private $validator;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, ValidatorInterface $validator)
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->validator = $validator;
    }

    public function handle(SolicitudAlojamientoCommand $command)
    {
   
        if (!$solicitud = $this->solicitudRepository->findOneByCodnum($command->getCodnum())) 
        {
            return Result::invalid('common.solicitud_no_encontrada');
        }

        $solicitud->setAlojamiento(
            $command->getAlojCheck(),
            $command->getAlojTipo(),
            $command->getAlojFini(),
            $command->getAlojFfin(),
            $command->getAlojFamilia(),
            $command->getAlojNoCheck()
        );

        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest('common.datos_no_validos', [
                'errores'   => ValidationErrorFormatter::toArray($violations),
                'solicitud' => $solicitud
            ]);
        }

        $this->solicitudRepository->actualizarSolicitud($solicitud);
        return Result::ok($solicitud);
    }
}

