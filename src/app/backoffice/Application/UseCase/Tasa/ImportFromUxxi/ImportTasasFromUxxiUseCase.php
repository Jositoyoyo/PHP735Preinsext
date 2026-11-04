<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

use Backoffice\Application\Abstractions\Persistence\Tasa\UxxiTasaQueryRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Application\ReadModel\Tasa\ImportTasasResultReadModel;
use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;
use Backoffice\Domain\Entity\Tasa\TasaAmbitoPresupuesto;
use Backoffice\Domain\Entity\Tasa\TasaConceptoPresupuesto;
use Backoffice\Domain\Exception\InvalidTasaException;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Psr\Log\LoggerInterface;

class ImportTasasFromUxxiUseCase
{
    /** @var UxxiTasaQueryRepositoryInterface */
    private $source;
    /** @var TasaRepositoryInterface */
    private $tasas;
    /** @var TransactionManagerInterface */
    private $transactions;
    /** @var LoggerInterface */
    private $logger;

    public function __construct(
        UxxiTasaQueryRepositoryInterface $source,
        TasaRepositoryInterface $tasas,
        TransactionManagerInterface $transactions,
        LoggerInterface $logger
    ) {
        $this->source = $source;
        $this->tasas = $tasas;
        $this->transactions = $transactions;
        $this->logger = $logger;
    }

    public function execute(ImportTasasFromUxxiCommand $command): Result
    {
        if (!SearchTasasFromUxxiUseCase::isValidFilter(
            $command->getAnyoAcademico(),
            $command->getCursoCodigo()
        )) {
            return Result::badRequest('backoffice.tasas.messages.import_filter_invalid');
        }
        if (!$command->getSelectionIds()) {
            return Result::badRequest('backoffice.tasas.messages.import_selection_required');
        }
        if ($command->getConceptoPresupuesto() === '') {
            return Result::badRequest('backoffice.tasas.messages.import_concept_required');
        }
        if (!TasaConceptoPresupuesto::isValid($command->getConceptoPresupuesto())) {
            return Result::badRequest('backoffice.tasas.messages.import_concept_invalid');
        }
        if ($command->getAmbitoPresupuesto() === '') {
            return Result::badRequest('backoffice.tasas.messages.import_scope_required');
        }
        if (!TasaAmbitoPresupuesto::isValid($command->getAmbitoPresupuesto())) {
            return Result::badRequest('backoffice.tasas.messages.import_scope_invalid');
        }

        try {
            $groups = UxxiTasaRowGrouper::group(
                $this->source->findByAcademicYearAndCourse(
                    $command->getAnyoAcademico(),
                    $command->getCursoCodigo()
                )
            );
            $selectedRows = $this->resolveSelections($command, $groups);
            if ($selectedRows === null) {
                return Result::badRequest(
                    'backoffice.tasas.messages.import_selection_invalid'
                );
            }

            $summary = $this->transactions->transactional(function () use (
                $selectedRows,
                $command
            ) {
                $summary = new ImportTasasResultReadModel(count($selectedRows));
                foreach ($selectedRows as $row) {
                    $this->importRow(
                        $row,
                        $command->getConceptoPresupuesto(),
                        $command->getAmbitoPresupuesto(),
                        $summary
                    );
                }

                return $summary;
            });

            return Result::ok($summary, 'backoffice.tasas.messages.imported');
        } catch (InvalidTasaException $exception) {
            return Result::badRequest($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Technical failure importing UXXI fees.',
                ['exception' => $exception]
            );

            return Result::error('backoffice.tasas.messages.import_failed');
        }
    }

    /**
     * @param array<string,UxxiTasaRowReadModel[]> $groups
     * @return UxxiTasaRowReadModel[]|null
     */
    private function resolveSelections(
        ImportTasasFromUxxiCommand $command,
        array $groups
    ): ?array {
        $selectedRows = [];
        foreach ($command->getSelectionIds() as $selectionId) {
            if (!isset($groups[$selectionId])
                || UxxiTasaRowGrouper::isAmbiguous($groups[$selectionId])) {
                return null;
            }

            $row = reset($groups[$selectionId]);
            if ($row->getCursoCodigo() !== $command->getCursoCodigo()
                || $row->getAnyoAcademico() !== $command->getAnyoAcademico()) {
                return null;
            }

            try {
                SearchTasasFromUxxiUseCase::candidate($row);
            } catch (InvalidTasaException $exception) {
                return null;
            }
            $selectedRows[] = $row;
        }

        return $selectedRows;
    }

    private function importRow(
        UxxiTasaRowReadModel $row,
        string $conceptoPresupuesto,
        string $ambitoPresupuesto,
        ImportTasasResultReadModel $summary
    ): void {
        $candidate = SearchTasasFromUxxiUseCase::candidate($row);
        $existing = $this->tasas->findByUxxiId($row->getUxxiId());

        if ($existing === null) {
            $candidate->classifyForBudget(
                $conceptoPresupuesto,
                $ambitoPresupuesto
            );
            $this->tasas->save($candidate);
            $summary->created();

            return;
        }
        if ($existing->getCursoCodigo() !== $candidate->getCursoCodigo()
            || $existing->getAnyoAcademico() !== $candidate->getAnyoAcademico()) {
            throw new InvalidTasaException(
                'backoffice.tasas.messages.import_inconsistent'
            );
        }

        $now = new \DateTimeImmutable();
        $synchronized = $existing->synchronize(
            $candidate->getDescripcion(),
            $candidate->getImporte(),
            $candidate->getDescripcionIngles(),
            $now
        );
        $classified = $existing->classifyForBudget(
            $conceptoPresupuesto,
            $ambitoPresupuesto,
            $now
        );
        if (!$synchronized && !$classified) {
            $summary->unchanged();

            return;
        }

        $this->tasas->save($existing);
        $summary->updated();
    }
}
