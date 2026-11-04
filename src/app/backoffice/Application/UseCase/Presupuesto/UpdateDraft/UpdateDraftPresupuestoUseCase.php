<?php

namespace Backoffice\Application\UseCase\Presupuesto\UpdateDraft;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Domain\ValueObject\Decimal;
use Base\Shared\Application\Result\Result;

class UpdateDraftPresupuestoUseCase
{
    
    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var TransactionManagerInterface */
    private $transactions;
    /** @var SelectablePresupuestoTasaRepositoryInterface */
    private $tasas;

    public function __construct(
        PresupuestoRepositoryInterface $budgets,
        TransactionManagerInterface $transactions,
        SelectablePresupuestoTasaRepositoryInterface $tasas
    ) {
        $this->budgets = $budgets;
        $this->transactions = $transactions;
        $this->tasas = $tasas;
    }

    public function execute(UpdateDraftCommand $command): Result
    {

        $budget = $this->budgets->findById($command->getId());
        if ($budget === null) {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        $rows = $command->getLines();
        $existingLines = $this->indexExistingLines($budget->getLineas());
        $this->validateLineIds($rows, $existingLines);

        $activeRows = $this->prepareActiveRows($rows, $existingLines);
        $availableRates = $this->loadAvailableRates($activeRows);
        $lines = $this->buildLines($activeRows, $availableRates);

        $budget->replaceDraft(
            $lines,
            $command->getRowVersion(),
            $command->getUserId(),
            new \DateTimeImmutable()
        );
        $this->save($budget);
        return Result::ok($budget, 'backoffice.presupuestos.messages.saved');

    }

    /**
     * @param PresupuestoLinea[] $lines
     * @return array<int, PresupuestoLinea>
     */
    private function indexExistingLines(array $lines): array
    {
        $indexedLines = [];
        foreach ($lines as $line) {
            if ($line->getId() !== null) {
                $indexedLines[$line->getId()] = $line;
            }
        }

        return $indexedLines;
    }

    /**
     * @param array<int, mixed> $rows
     * @param array<int, PresupuestoLinea> $existingLines
     */
    private function validateLineIds(array $rows, array $existingLines): void
    {
        $seenIds = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                throw new InvalidPresupuestoException(
                    'backoffice.presupuestos.messages.line_invalid'
                );
            }

            $rawId = trim((string) ($row['id'] ?? ''));
            if ($rawId === '') {
                continue;
            }

            $id = $rawId;
            if (
                !$this->isPositiveInteger($rawId)
                || !isset($existingLines[$id])
                || isset($seenIds[$id])
            ) {
                throw new InvalidPresupuestoException(
                    'backoffice.presupuestos.messages.line_id_invalid'
                );
            }

            $seenIds[$id] = true;
        }
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, PresupuestoLinea> $existingLines
     * @return array<int, array{old: PresupuestoLinea|null, rateId: string, quantity: string}>
     */
    private function prepareActiveRows(array $rows, array $existingLines): array
    {
        $activeRows = [];
        $rateIds = [];

        foreach (array_values($rows) as $row) {
            $rawId = trim((string) ($row['id'] ?? ''));
            $oldLine = $rawId === '' ? null : $existingLines[$rawId];

            if (!empty($row['_delete'])) {
                if ($oldLine === null) {
                    throw new InvalidPresupuestoException(
                        'backoffice.presupuestos.messages.line_id_invalid'
                    );
                }
                continue;
            }

            $rateId = trim((string) ($row['tasaId'] ?? ''));
            $quantity = trim((string) ($row['cantidad'] ?? ''));
            $this->validateRateAndQuantity($rateId, $quantity, $rateIds);

            $rateIds[$rateId] = true;
            $activeRows[] = [
                'old' => $oldLine,
                'rateId' => $rateId,
                'quantity' => $quantity,
            ];
        }

        return $activeRows;
    }

    /** @param array<string, bool> $rateIds */
    private function validateRateAndQuantity(string $rateId, string $quantity, array $rateIds): void 
    {
        if ($rateId === '') {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.rate_required'
            );
        }
        if (!$this->isPositiveInteger($rateId)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.rate_unavailable'
            );
        }
        if (!$this->isPositiveInteger($quantity)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.quantity_invalid'
            );
        }
        if (isset($rateIds[$rateId])) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.rate_duplicate'
            );
        }
    }

    private function isPositiveInteger(string $value): bool
    {
        return preg_match('/^[1-9]\d*$/', $value) === 1;
    }

    /**
     * @param array<int, array{old: PresupuestoLinea|null, rateId: string, quantity: string}> $activeRows
     * @return array<string, SelectablePresupuestoTasaReadModel>
     */
    private function loadAvailableRates(array $activeRows): array
    {
        $rateIds = [];
        foreach ($activeRows as $row) {
            $rateIds[$row['rateId']] = true;
        }

        $availableRates = [];
        foreach ($this->tasas->findByIds(array_keys($rateIds)) as $rate) {
            if ($rate instanceof SelectablePresupuestoTasaReadModel) {
                $availableRates[(string) $rate->getId()] = $rate;
            }
        }

        if (count($availableRates) !== count($rateIds)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.rate_unavailable'
            );
        }

        return $availableRates;
    }

    /**
     * @param array<int, array{old: PresupuestoLinea|null, rateId: string, quantity: string}> $activeRows
     * @param array<string, SelectablePresupuestoTasaReadModel> $availableRates
     * @return PresupuestoLinea[]
     */
    private function buildLines(array $activeRows, array $availableRates): array
    {
        $lines = [];
        foreach ($activeRows as $row) {
            $lines[] = $this->buildLine(
                $row['old'],
                $availableRates[$row['rateId']],
                $row['rateId'],
                $row['quantity'],
                (string) (count($lines) + 1)
            );
        }

        return $lines;
    }

    private function buildLine(?PresupuestoLinea $oldLine, SelectablePresupuestoTasaReadModel $rate, string $rateId, string $quantity, string $order): PresupuestoLinea 
    {
        $preserveSnapshot = $oldLine !== null
            && $oldLine->getTasaId() === $rateId
            && $oldLine->hasCompleteRateSnapshot();
        $description = $preserveSnapshot
            ? $oldLine->getDescripcion()
            : $rate->getDescripcion();
        $price = $preserveSnapshot
            ? $oldLine->getPrecioUnitario()
            : Decimal::normalize($rate->getImporte());
        $concept = $preserveSnapshot
            ? $oldLine->getConceptoPresupuesto()
            : $rate->getConceptoPresupuesto();

        if ($oldLine === null) {
            return PresupuestoLinea::create(
                $order,
                $rateId,
                $description,
                $quantity,
                $price,
                $concept
            );
        }

        $lineId = $oldLine->getId();
        if ($lineId === null) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.line_id_invalid'
            );
        }

        return PresupuestoLinea::reconstitute(
            $lineId,
            $order,
            $rateId,
            $description,
            $quantity,
            $price,
            $concept
        );
    }

    private function save(Presupuesto $budget): void
    {
        $this->transactions->transactional(function () use ($budget): void {
            $this->budgets->save($budget);
        });
    }
}
