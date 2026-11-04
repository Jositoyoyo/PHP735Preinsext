<?php

namespace Backoffice\Application\UseCase\Recibo\Carta;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaGeneratorInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Service\Recibo\CartaConfirmacionMatriculaViewDataFactory;
use Backoffice\Application\Service\Recibo\SolicitudReciboEligibility;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;
use Base\Shared\Application\Result\Result;

class GenerateCartaConfirmacionMatriculaUseCase
{

    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudes;
    /** @var ReciboMatriculaRepositoryInterface */
    private $receipts;
    /** @var SolicitudReciboEligibility */
    private $eligibility;
    /** @var CartaConfirmacionMatriculaViewDataFactory */
    private $factory;
    /** @var CartaConfirmacionMatriculaGeneratorInterface */
    private $generator;

    public function __construct(SolicitudDetailRepositoryInterface $solicitudes, ReciboMatriculaRepositoryInterface $receipts, SolicitudReciboEligibility $eligibility, CartaConfirmacionMatriculaViewDataFactory $factory, CartaConfirmacionMatriculaGeneratorInterface $generator)
    {
        $this->solicitudes = $solicitudes;
        $this->receipts = $receipts;
        $this->eligibility = $eligibility;
        $this->factory = $factory;
        $this->generator = $generator;
    }

    public function execute(string $solicitudId): Result
    {
       
        if (!$solicitud = $this->solicitudes->findByCodnum($solicitudId)) 
        {
            return Result::notFound('app.solicitudes.recibos.messages.not_found');
        }

        if (!$this->eligibility->isEligible($solicitud->getEstadoPreferenciaId())) 
        {
            return Result::invalid('app.solicitudes.recibos.messages.letter_unavailable');
        }

        if(!$this->receipts->hasAnyByAcademicYearCourseAndDocument($solicitud->getAnyoAcademico(), $solicitud->getCursoCodalf(), $solicitud->getNumeroDocumento()))
        {
            return Result::invalid('app.solicitudes.recibos.messages.letter_unavailable');
        }

        return $this->generateCartaConfirmacionMatricula($solicitud);

    }

    private function generateCartaConfirmacionMatricula(SolicitudDetailReadModel $solicitud): Result
    {
        try {
            return Result::ok($this->generator->generate($this->factory->create($solicitud)));
        } catch (\Throwable $error) {
            return Result::error('app.solicitudes.recibos.messages.letter_unavailable');
        }
    }
}
