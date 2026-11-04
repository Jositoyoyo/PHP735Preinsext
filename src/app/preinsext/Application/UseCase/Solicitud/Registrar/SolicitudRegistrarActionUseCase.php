<?php

namespace Preinsext\Application\UseCase\Solicitud\Registrar;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudRegistrarActionUseCase
{

    /** @var ValidatorInterface */
    private $validator;
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var CommandRunnerInterface */
    private $commandRunner;

    public function __construct(
        ValidatorInterface $validator, 
        SolicitudRepositoryInterface $solicitudRepository,
        CommandRunnerInterface $commandRunner
    ) 
    {
        $this->validator = $validator;
        $this->solicitudRepository = $solicitudRepository;
        $this->commandRunner = $commandRunner;
    }

    public function handle(SolicitudRegistrarCommand $command): Result
    {

        if(!$solicitud = $this->solicitudRepository->findOneBorradorByCodnum($command->getCodnum()))
        {
           return Result::invalid("item_no_encontrado");
        }

        $solicitud->setAceptoCondiciones($command->getAceptoCondiciones());
        $solicitud->setConsientoImagen($command->getConsientoImagen());
        $solicitud->setIdiomaFormulario($command->getIdiomaFormulario());

        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest('common.datos_no_validos', [
                'errores'  => ValidationErrorFormatter::toArray($violations),
                'solicitud' => $solicitud
            ]);
        }

        $this->solicitudRepository->registrarSolicitud($solicitud);
        
        $this->commandRunner->runAsync(
            CommandRequest::fromParts([
                'php',
                'console-app.php',
                'preinsext:solicitud-registro-email',
                '--codnum=' . $command->getCodnum(),
            ])
        );

        return Result::ok($solicitud);
        
    }

}

