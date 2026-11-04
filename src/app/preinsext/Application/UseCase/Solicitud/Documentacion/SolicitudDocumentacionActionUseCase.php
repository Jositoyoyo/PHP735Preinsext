<?php

namespace Preinsext\Application\UseCase\Solicitud\Documentacion;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Application\Abstractions\Solicitud\ISolicitudDocumentacionService;
use Preinsext\Application\Service\Solicitud\SolicitudDocumentacionFileValidator;

class SolicitudDocumentacionActionUseCase
{
    
    /** @var ValidatorInterface */
    private $validator;
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var ISolicitudDocumentacionService */
    private $documentacionService;
    /** @var SolicitudDocumentacionFileValidator */
    private $fileValidator;

    public function __construct(
        SolicitudRepositoryInterface $solicitudRepository, 
        ValidatorInterface $validator, 
        ISolicitudDocumentacionService $documentacionService, 
        SolicitudDocumentacionFileValidator $fileValidator) 
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->validator = $validator;
        $this->documentacionService = $documentacionService;
        $this->fileValidator = $fileValidator;
    }

    public function handle(SolicitudDocumentacionCommand $command): Result
    {
        
        if (!$solicitud = $this->solicitudRepository->findOneBorradorByCodnum($command->getCodnum())) 
        {
            return Result::invalid('app.validation.solicitud_no_encontrada');
        }

        $solicitud->setMetodoPago($command->getMetodoPago());

        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest('common.datos_no_validos', [
                'errores'   => ValidationErrorFormatter::toArray($violations),
                'solicitud' => $solicitud
            ]);
        }

        $fileErrors = $this->fileValidator->validate($command);
        if (count($fileErrors) > 0) 
        {
            return Result::badRequest('common.datos_no_validos', [
                'errores'   => $fileErrors,
                'solicitud' => $solicitud
            ]);
        }

        $this->documentacionService->actualizarSolicitud($solicitud);
        $this->documentacionService->gestionarDocumentacion($solicitud, $command);

        return Result::ok($solicitud);
        
    }
}
