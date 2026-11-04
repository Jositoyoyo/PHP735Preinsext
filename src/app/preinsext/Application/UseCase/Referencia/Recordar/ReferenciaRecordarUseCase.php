<?php

namespace Preinsext\Application\UseCase\Referencia\Recordar;

use Base\Shared\Application\Result\Result;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class ReferenciaRecordarUseCase
{

      /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var CommandRunnerInterface */
    private $commandRunner;

    public function __construct(CommandRunnerInterface $commandRunner, SolicitudRepositoryInterface $solicitudRepository) 
    {
        $this->commandRunner = $commandRunner;
        $this->solicitudRepository = $solicitudRepository;
    }

    public function handle(string $tipodoc, string $numdoc): Result
    {

        if (!$solicitud = $this->solicitudRepository->findOneUltimaNoBorradorByTipoDocNumDoc($tipodoc, $numdoc)) 
        {
            return Result::invalid('referencia.no_enviada');
        }

        $this->commandRunner->runAsync(
            CommandRequest::fromParts([
                'php',
                'console-app.php',
                'preinsext:referencia-enviar-email',
                '--codnum=' . $solicitud->getCodnum(),
            ])
        );

        return Result::ok();
        
    }
}