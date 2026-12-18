<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\ImportFromUxxi;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiCommand;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiUseCase;
use Backoffice\Application\Abstractions\Persistence\Tasa\UxxiTasaQueryRepositoryInterface;
use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class ImportTasasFromUxxiUseCaseTest extends TestCase
{
    public function testImportsOnlySelectedRowsAndUsesUxxiIdentity(): void
    {
        $first = $this->row('10', '10');
        $second = $this->row('20', '20');
        $repository = new InMemoryTasaRepository();

        $summary = $this->useCase([$first, $second], $repository, new ImmediateTransactionManager())
            ->execute($this->command([$second->getSelectionId()]))
            ->getData();

        self::assertSame(1, $summary->getTotalLeidas());
        self::assertSame(1, $summary->getTotalCreadas());
        self::assertSame('20', $repository->first()->getUxxiId());
        self::assertSame('MATRICULA', $repository->first()->getConceptoPresupuesto());
        self::assertSame('GENERAL', $repository->first()->getAmbitoPresupuesto());
    }

    public function testRejectsSelectionOutsideTheRequestedPage(): void
    {
        $visible = $this->row('10', '10');
        $outside = $this->row('20', '20');
        $source = $this->createMock(UxxiTasaQueryRepositoryInterface::class);
        $source->expects(self::once())->method('findPage')->with('2026-27', 'A001', 2, 200, 'importe', 'DESC')->willReturn(['rows' => [$visible], 'total' => 301]);
        $repository = new InMemoryTasaRepository();
        $useCase = new ImportTasasFromUxxiUseCase($source, $repository, new ImmediateTransactionManager(), new NullLogger());
        $page = new \Backoffice\Application\UseCase\Tasa\ImportFromUxxi\TasaImportPage(2, 200, 'importe', 'DESC');
        $result = $useCase->execute(new ImportTasasFromUxxiCommand('2026-27', 'A001', [$outside->getSelectionId()], 'MATRICULA', 'GENERAL', $page));
        self::assertTrue($result->isFailure());
        self::assertSame(0, $repository->count());
    }

    public function testImportsMultipleCoursesWithoutFilterAndForcesGeneral(): void
    {
        $first = $this->row('10', '10');
        $second = new UxxiTasaRowReadModel('20', 'B002', 'Other', 'Other', '20', '7', 'D', '550', '2026-27');
        $repository = new InMemoryTasaRepository();
        $existing = Tasa::imported('10', 'A001', '2026-27', 'Matrícula', '10', 'Tuition');
        $existing->classifyForBudget('MATRICULA', 'CEFE');
        $repository->save($existing);
        $result = $this->useCase([$first, $second], $repository, new ImmediateTransactionManager())->execute(new ImportTasasFromUxxiCommand('2026-27', '', [$first->getSelectionId(), $second->getSelectionId()], 'MATRICULA', 'CEFE'));
        self::assertTrue($result->isSuccess());
        self::assertSame(1, $result->getData()->getTotalActualizadas());
        self::assertSame(1, $result->getData()->getTotalCreadas());
        foreach ($repository->all() as $rate) { self::assertSame('GENERAL', $rate->getAmbitoPresupuesto()); }
        $invalid = $this->useCase([$second], new InMemoryTasaRepository(), new ImmediateTransactionManager())->execute(new ImportTasasFromUxxiCommand('2026-27', 'A001', [$second->getSelectionId()], 'MATRICULA', 'GENERAL'));
        self::assertTrue($invalid->isFailure());
        $otherYear = new UxxiTasaRowReadModel('30', 'B002', 'Other', 'Other', '20', '7', 'D', '550', '2025-26');
        $invalid = $this->useCase([$otherYear], new InMemoryTasaRepository(), new ImmediateTransactionManager())->execute(new ImportTasasFromUxxiCommand('2026-27', '', [$otherYear->getSelectionId()], 'MATRICULA', 'GENERAL'));
        self::assertTrue($invalid->isFailure());
    }

    public function testIsIdempotentAndSynchronizesBothDescriptionsAndAmount(): void
    {
        $row = $this->row('20', '10', 'Matrícula', 'Tuition');
        $repository = new InMemoryTasaRepository();
        $repository->save(Tasa::imported('10', 'A001', '2026-27', 'Anterior', '10', 'Previous'));
        $useCase = $this->useCase([$row], $repository, new ImmediateTransactionManager());

        $updated = $useCase->execute($this->command([$row->getSelectionId()]))->getData();
        $unchanged = $useCase->execute($this->command([$row->getSelectionId()]))->getData();

        self::assertSame(1, $updated->getTotalActualizadas());
        self::assertSame(1, $unchanged->getTotalSinCambios());
        self::assertSame('Matrícula', $repository->first()->getDescripcion());
        self::assertSame('Tuition', $repository->first()->getDescripcionIngles());
        self::assertSame('20.00', $repository->first()->getImporte());
        self::assertSame('MATRICULA', $repository->first()->getConceptoPresupuesto());
        self::assertSame('GENERAL', $repository->first()->getAmbitoPresupuesto());
    }

    public function testCommandNormalizesClassificationAndAppliesItToWholeBatch(): void
    {
        $first = $this->row('10', '10');
        $second = $this->row('20', '20');
        $repository = new InMemoryTasaRepository();
        $repository->save(Tasa::imported(
            '10',
            'A001',
            '2026-27',
            'Anterior',
            '5',
            'Previous'
        ));
        $command = new ImportTasasFromUxxiCommand(
            ' 2026-27 ',
            ' A001 ',
            [$first->getSelectionId(), $second->getSelectionId()],
            ' ALOJAMIENTO ',
            ' GENERAL '
        );

        self::assertSame('ALOJAMIENTO', $command->getConceptoPresupuesto());
        self::assertSame('GENERAL', $command->getAmbitoPresupuesto());

        $summary = $this->useCase(
            [$first, $second],
            $repository,
            new ImmediateTransactionManager()
        )->execute($command)->getData();

        self::assertSame(1, $summary->getTotalCreadas());
        self::assertSame(1, $summary->getTotalActualizadas());
        foreach ($repository->all() as $rate) {
            self::assertSame('ALOJAMIENTO', $rate->getConceptoPresupuesto());
            self::assertSame('GENERAL', $rate->getAmbitoPresupuesto());
        }
    }

    public function testRejectsInvalidFilterSelectionAmbiguityAndContextCollision(): void
    {
        $valid = $this->row('10', '10');
        $invalid = $this->row('-1', '30');

        self::assertTrue($this->useCase([$valid], new InMemoryTasaRepository(), new ImmediateTransactionManager())
            ->execute(new ImportTasasFromUxxiCommand(
                'bad',
                'A001',
                [$valid->getSelectionId()],
                'MATRICULA',
                'CEFE'
            ))
            ->isFailure());
        self::assertTrue($this->useCase([$valid], new InMemoryTasaRepository(), new ImmediateTransactionManager())
            ->execute($this->command([]))
            ->isFailure());
        self::assertTrue($this->useCase([$valid], new InMemoryTasaRepository(), new ImmediateTransactionManager())
            ->execute($this->command([str_repeat('a', 64)]))
            ->isFailure());
        self::assertTrue($this->useCase([$invalid], new InMemoryTasaRepository(), new ImmediateTransactionManager())
            ->execute($this->command([$invalid->getSelectionId()]))
            ->isFailure());
        self::assertTrue($this->useCase([
            $valid,
            $this->row('20', '10'),
        ], new InMemoryTasaRepository(), new ImmediateTransactionManager())
            ->execute($this->command([$valid->getSelectionId()]))
            ->isFailure());

        $repository = new InMemoryTasaRepository();
        $repository->save(Tasa::imported('10', 'B002', '2026-27', 'Matrícula', '10', 'Tuition'));
        self::assertTrue($this->useCase([$valid], $repository, new ImmediateTransactionManager())
            ->execute($this->command([$valid->getSelectionId()]))
            ->isFailure());
    }

    public function testWholeBatchRunsInsideOneTransactionAndTechnicalFailureIsReported(): void
    {
        $row = $this->row('20', '10');
        $repository = new InMemoryTasaRepository();
        $transactions = new RecordingTransactionManager();
        $result = $this->useCase([$row], $repository, $transactions)
            ->execute($this->command([$row->getSelectionId()]));

        self::assertTrue($result->isSuccess());
        self::assertSame(1, $transactions->calls);

        $failedRepository = new InMemoryTasaRepository();
        $failedRepository->failOnSaveCall(2);
        $secondRow = $this->row('30', '20');
        $failure = $this->useCase(
            [$row, $secondRow],
            $failedRepository,
            new SnapshotTransactionManager($failedRepository)
        )->execute($this->command([
            $row->getSelectionId(),
            $secondRow->getSelectionId(),
        ]));
        self::assertTrue($failure->isFailure());
        self::assertSame(0, $failedRepository->count());
    }

    public function testRejectsMissingOrInvalidClassificationBeforeSourceAndTransaction(): void
    {
        $invalidPairs = [
            ['', 'CEFE', 'backoffice.tasas.messages.import_concept_required'],
            ['SECRETARIA', 'CEFE', 'backoffice.tasas.messages.import_concept_invalid'],
            ['UNKNOWN', 'CEFE', 'backoffice.tasas.messages.import_concept_invalid'],
        ];

        foreach ($invalidPairs as $pair) {
            $source = $this->createMock(UxxiTasaQueryRepositoryInterface::class);
            $source->expects(self::never())->method('findPage');
            $transactions = new RecordingTransactionManager();
            $useCase = new ImportTasasFromUxxiUseCase(
                $source,
                new InMemoryTasaRepository(),
                $transactions,
                new NullLogger()
            );

            $result = $useCase->execute(new ImportTasasFromUxxiCommand(
                '2026-27',
                'A001',
                ['selection'],
                $pair[0],
                $pair[1]
            ));

            self::assertTrue($result->isFailure(), implode('/', $pair));
            self::assertSame($pair[2], $result->getMessage(), implode('/', $pair));
            self::assertSame(0, $transactions->calls, implode('/', $pair));
        }
    }

    private function command(array $selectionIds): ImportTasasFromUxxiCommand
    {
        return new ImportTasasFromUxxiCommand(
            '2026-27',
            'A001',
            $selectionIds,
            'MATRICULA',
            'CEFE'
        );
    }

    private function row(
        string $amount,
        string $id,
        string $description = 'Matrícula',
        ?string $englishDescription = 'Tuition'
    ): UxxiTasaRowReadModel {
        return new UxxiTasaRowReadModel(
            $id,
            'A001',
            $description,
            $englishDescription,
            $amount,
            '7',
            'D',
            '550',
            '2026-27'
        );
    }

    private function useCase(
        array $rows,
        TasaRepositoryInterface $repository,
        TransactionManagerInterface $transactions
    ): ImportTasasFromUxxiUseCase {
        $source = $this->createMock(UxxiTasaQueryRepositoryInterface::class);
        $source->method('findPage')->willReturn(['rows' => $rows, 'total' => count($rows)]);

        return new ImportTasasFromUxxiUseCase(
            $source,
            $repository,
            $transactions,
            new NullLogger()
        );
    }
}

class InMemoryTasaRepository implements TasaRepositoryInterface
{
    /** @var Tasa[] */
    private $items = [];
    /** @var int|null */
    private $failingSaveCall;
    /** @var int */
    private $saveCalls = 0;

    public function findById(string $id): ?Tasa { return null; }
    public function findByUxxiId(string $uxxiId): ?Tasa { return $this->items[$uxxiId] ?? null; }
    public function save(Tasa $tasa): void
    {
        ++$this->saveCalls;
        if ($this->failingSaveCall === $this->saveCalls) {
            throw new \RuntimeException('save failed');
        }
        $this->items[$tasa->getUxxiId()] = $tasa;
    }
    public function remove(string $id): void {}
    public function count(): int { return count($this->items); }
    public function first(): Tasa { return reset($this->items); }
    public function all(): array { return array_values($this->items); }
    public function failOnSaveCall(int $call): void
    {
        $this->saveCalls = 0;
        $this->failingSaveCall = $call;
    }
    public function snapshot(): array
    {
        return array_map(static function (Tasa $tasa): Tasa {
            return clone $tasa;
        }, $this->items);
    }
    public function restore(array $snapshot): void
    {
        $this->items = $snapshot;
    }
}

class ImmediateTransactionManager implements TransactionManagerInterface
{
    public function transactional(callable $operation) { return $operation(); }
}

class RecordingTransactionManager implements TransactionManagerInterface
{
    /** @var int */
    public $calls = 0;

    public function transactional(callable $operation)
    {
        ++$this->calls;

        return $operation();
    }
}

class SnapshotTransactionManager implements TransactionManagerInterface
{
    /** @var InMemoryTasaRepository */
    private $repository;

    public function __construct(InMemoryTasaRepository $repository)
    {
        $this->repository = $repository;
    }

    public function transactional(callable $operation)
    {
        $snapshot = $this->repository->snapshot();
        try {
            return $operation();
        } catch (\Throwable $exception) {
            $this->repository->restore($snapshot);
            throw $exception;
        }
    }
}
