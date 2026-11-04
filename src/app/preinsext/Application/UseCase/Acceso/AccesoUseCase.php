<?php

namespace Preinsext\Application\UseCase\Acceso;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Entity\Persona;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;

class AccesoUseCase
{

    /** @var ValidatorInterface */
    private $validator;
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var PeriodoAcademicoRepositoryInterface */
    private $periodoAcademicoRepository;

    public function __construct(ValidatorInterface $validator, SolicitudRepositoryInterface $solicitudRepository, PeriodoAcademicoRepositoryInterface $periodoAcademicoRepository)
    {
        $this->validator  = $validator;
        $this->solicitudRepository = $solicitudRepository;
        $this->periodoAcademicoRepository = $periodoAcademicoRepository;
    }

    public function handle(AccesoCommand $command): Result
    {

        $command->normalize();

        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $periodoAcademico = $this->periodoAcademicoRepository->findLatest();
        
        if ($solicitud = $this->solicitudRepository->findOneUltimaNoBorradorByTipoDocNumDoc($command->getTipoDocumento(), $command->getNumDocumento()))
        {
             $persona = Persona::createFromSolicitud(
                $solicitud->getTipodoc(), 
                $solicitud->getNumdoc(),
                $solicitud->getNombre(),
                $solicitud->getApellidos(),
                $solicitud->getDatnactoFormatted(),
                $solicitud->getPaiNacional(),
                $solicitud->getPaiDom(),
                $solicitud->getDomdom(),
                $solicitud->getEmail(),
                $solicitud->getTelefono(),
                $solicitud->getMovil(),
                $solicitud->getReferencia()
             );

            return Result::ok([
                'persona' => $persona, 
                'periodo' => $periodoAcademico
            ]);
        }

        $persona = Persona::nueva(
            $command->getTipoDocumento(),
            $command->getNumDocumento()
        );
    
        return Result::ok([
            'persona' => $persona, 
            'periodo' => $periodoAcademico
        ]);


    }   
}
