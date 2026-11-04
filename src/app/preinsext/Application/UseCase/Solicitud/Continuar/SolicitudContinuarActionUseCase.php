<?php

namespace Preinsext\Application\UseCase\Solicitud\Continuar;

use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudContinuarActionUseCase
{
    
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository) 
    {
        $this->solicitudRepository = $solicitudRepository;        
    }

    public function handle(SolicitudContinuarCommand $command) : Result
    {

        if(!$solicictud = $this->solicitudRepository->findOneBorradorByTipoDocNumDoc($command->getTipodoc(), $command->getNumdoc()))
        {
            return Result::invalid("common.borrador_no_encontrado");
        }
        
        return Result::ok($solicictud);

    }
}
