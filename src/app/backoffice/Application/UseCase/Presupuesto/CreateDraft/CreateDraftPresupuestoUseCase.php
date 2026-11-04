<?php

namespace Backoffice\Application\UseCase\Presupuesto\CreateDraft;

use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class CreateDraftPresupuestoUseCase
{
    
    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudDetailRepository;
    /** @var PresupuestoRepositoryInterface */
    private $presupuestoRepository;
    /** @var TransactionManagerInterface */
    private $transactions;

    public function __construct(SolicitudDetailRepositoryInterface $solicitudDetailRepository, PresupuestoRepositoryInterface $presupuestoRepository, TransactionManagerInterface $transactions) 
    {
        $this->solicitudDetailRepository = $solicitudDetailRepository;
        $this->presupuestoRepository = $presupuestoRepository;
        $this->transactions = $transactions;
    }

    public function execute(string $solicitudId, string $usuarioId): Result
    {

        if (!$solicitud = $this->solicitudDetailRepository->findByCodnum($solicitudId)) 
        {
            return Result::invalid('backoffice.presupuestos.messages.request_not_found');
        }

        if ($solicitud->getIdEstado() !== 'A') 
        {
            return Result::invalid('backoffice.presupuestos.messages.request_not_admitted');
        }

        if ($this->presupuestoRepository->findDraftBySolicitudId($solicitudId)) 
        { 
            return Result::badRequest('backoffice.presupuestos.messages.draft_exists');
        }

        // vamos a dejar lo esencial
        $budget = Presupuesto::createDraft(
            $solicitud->getCodnum(),
            $solicitud->getAnyoAcademico(),
            $solicitud->getNombreCompleto(),
            $solicitud->getEmail(),
            $solicitud->getIdiomaFormulario(), // revisar al guardar
            $solicitud->getCursoCodalf(),
            $solicitud->getCursoDescripcion(), // importarte si es otra fecha
            $solicitud->getCursoTipoCodalf(),
            $solicitud->getCursoFechaInicio(), // importarte si es otra fecha
            $solicitud->getCursoFechaFin(), // importarte si es otra fecha
            $solicitud->getAlojTipo(),
            $solicitud->getAlojFechaInicio(), // si tiene claro
            $solicitud->getAlojFechaFin(),
            null,
            [],
            $usuarioId,
            new \DateTimeImmutable()
        );
        
        return $this->saveWithTransaction($budget);

    }

    public function saveWithTransaction(Presupuesto $budget): Result
    {
        try {
            $this->transactions->transactional(function () use ($budget): void {
                $this->presupuestoRepository->save($budget);
            });
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.create_failed');
        }
        return Result::created($budget, 'backoffice.presupuestos.messages.draft_created');
    }
}
