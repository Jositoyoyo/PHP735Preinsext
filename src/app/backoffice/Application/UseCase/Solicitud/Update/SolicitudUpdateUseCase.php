<?php

namespace Backoffice\Application\UseCase\Solicitud\Update;

use Backoffice\Domain\Entity\Solicitud\SolicitudHistorial;
use Backoffice\Domain\Repository\Solicitud\SolicitudHistorialRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudPreferenciasRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudUpdateUseCase
{

    /** @var SolicitudHistorialRepositoryInterface */
    private $solicitudHistorialRepository;

     /** @var SolicitudPreferenciasRepositoryInterface */
    private $preferenciasRepository;

     /** @var UimpRepositoryInterface */
    private $uimpRepository;

    /** @var ValidatorInterface */
    private $validator;

    public function __construct(SolicitudPreferenciasRepositoryInterface $preferenciasRepository, SolicitudHistorialRepositoryInterface $solicitudHistorialRepository,  UimpRepositoryInterface $uimpRepository, ValidatorInterface $validator)
    {
        $this->preferenciasRepository = $preferenciasRepository;
        $this->solicitudHistorialRepository = $solicitudHistorialRepository;
        $this->uimpRepository = $uimpRepository;
        $this->validator = $validator;
    }

    public function execute(SolicitudUpdateUpdateCommand $request): Result
    {
        $request->normalize();
        $violations = $this->validator->validate($request);

        if (count($violations) > 0) 
        {
            return Result::invalid(ValidationErrorFormatter::toString($violations));
        }

        if (!$preferencias = $this->preferenciasRepository->findOneBySolCodnum($request->getCodnum()))
        {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }

        if(!$preferenciaAnterior = $this->uimpRepository->findEstadoPreferenciasByCodalf($preferencias->getIdEstado()))
        {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }

        if(!$preferenciaNueva = $this->uimpRepository->findEstadoPreferenciasByCodalf($request->getIdEstado()))
        {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }

        $preferencias->setIdEstado($preferenciaNueva->id);
        $preferencias->setObservaciones($request->getObservaciones());
        $preferencias->setMotivosDenegacion($request->getMotivosDenegacion());

        $this->preferenciasRepository->update($preferencias);

        $this->solicitudHistorialRepository->insert(
            SolicitudHistorial::add(
                $preferencias->getSolCodnum(),
                $preferenciaAnterior->descripcion,
                $preferenciaNueva->descripcion,
                $request->getUsuario(),
                $request->getObservaciones() ? $request->getObservaciones() : '--',
            )
        );

        return Result::ok();

    }
}
