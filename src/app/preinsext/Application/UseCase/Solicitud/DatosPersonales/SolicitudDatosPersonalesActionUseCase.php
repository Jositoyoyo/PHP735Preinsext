<?php

namespace Preinsext\Application\UseCase\Solicitud\DatosPersonales;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Base\Shared\Application\Result\Result;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudDatosPersonalesActionUseCase
{
    /** @var ValidatorInterface */
    private $validator;
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;

    public function __construct(ValidatorInterface $validator, SolicitudRepositoryInterface $solicitudRepository)
    {
        $this->validator = $validator;
        $this->solicitudRepository = $solicitudRepository;
    }

    public function handle(SolicitudDatosPersonalesCommand $command): Result
    {
 
        $solicitud = $this->solicitudRepository->findOneByCodnum($command->getCodnum());

        if ($solicitud === null)
        {
            return Result::invalid("common.solicitud_no_encontrado");
        }

        $solicitud->setDatosPersonales(
            $command->getNombre(),
            $command->getApellidos(),
            $command->getSexo(),
            $command->getDatnacto(),
            $command->getPaiNacional(),
            $command->getOcupacion(),
            $command->getDomdom(),
            $command->getPaiDom(),
            $command->getPrvdom(),
            $command->getCpodom(),
            $command->getPreTelefono(),
            $command->getTelefono(),
            $command->getPreMovil(),
            $command->getMovil(),
            $command->getEmail(),
            $command->getNivelEspanol(),
            $command->getJustiEstudio(),
            $command->getTiempoEstudio(),
            $command->getComoConoce()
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

