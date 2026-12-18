<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\ImportFromUxxi;

use Backoffice\Application\ReadModel\Tasa\SearchTasaFromUxxiItemReadModel;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\SearchTasasFromUxxiCommand;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\SearchTasasFromUxxiUseCase;
use Backoffice\Application\Abstractions\Persistence\Tasa\UxxiTasaQueryRepositoryInterface;
use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class SearchTasasFromUxxiUseCaseTest extends TestCase
{
    public function testClassifiesNewChangedUnchangedAndInconsistentCandidates(): void
    {
        $repository = new SearchInMemoryTasaRepository();
        $repository->save(Tasa::imported('20', 'A001', '2026-27', 'Anterior', '20', 'Previous'));
        $unchanged = Tasa::imported('30', 'A001', '2026-27', 'Matrícula', '30', 'Tuition');
        $unchanged->classifyForBudget('MATRICULA', 'GENERAL');
        $repository->save($unchanged);
        $repository->save(Tasa::imported('40', 'B002', '2026-27', 'Matrícula', '40', 'Tuition'));

        $result = $this->useCase([
            $this->row('10', '10'),
            $this->row('20', '20'),
            $this->row('30', '30'),
            $this->row('40', '40'),
        ], $repository)->execute(new SearchTasasFromUxxiCommand('2026-27', 'A001'))->getData();

        $statuses = array_map(static function (SearchTasaFromUxxiItemReadModel $item): string {
            return $item->getStatus();
        }, $result->getItems());

        self::assertSame([
            SearchTasaFromUxxiItemReadModel::STATUS_NEW,
            SearchTasaFromUxxiItemReadModel::STATUS_CHANGED,
            SearchTasaFromUxxiItemReadModel::STATUS_UNCHANGED,
            SearchTasaFromUxxiItemReadModel::STATUS_INCONSISTENT,
        ], $statuses);
        self::assertSame(2, $result->getSelectableCount());
    }

    public function testEnglishDescriptionParticipatesInChangeDetection(): void
    {
        $repository = new SearchInMemoryTasaRepository();
        $repository->save(Tasa::imported('10', 'A001', '2026-27', 'Matrícula', '10', 'Old'));

        $item = $this->useCase([$this->row('10', '10')], $repository)
            ->execute(new SearchTasasFromUxxiCommand('2026-27', 'A001'))
            ->getData()
            ->getItems()[0];

        self::assertSame(SearchTasaFromUxxiItemReadModel::STATUS_CHANGED, $item->getStatus());
        self::assertSame('Tuition', $item->getDescripcionIngles());
    }

    public function testMarksAmbiguousAndInvalidCandidatesIndependently(): void
    {
        $result = $this->useCase([
            $this->row('10', '10'),
            $this->row('20', '10'),
            $this->row('-1', '30'),
            $this->row('40', '40'),
        ], new SearchInMemoryTasaRepository())
            ->execute(new SearchTasasFromUxxiCommand('2026-27', 'A001'))
            ->getData();

        self::assertSame(SearchTasaFromUxxiItemReadModel::STATUS_AMBIGUOUS, $result->getItems()[0]->getStatus());
        self::assertSame(SearchTasaFromUxxiItemReadModel::STATUS_INVALID, $result->getItems()[1]->getStatus());
        self::assertSame(SearchTasaFromUxxiItemReadModel::STATUS_NEW, $result->getItems()[2]->getStatus());
    }

    public function testRejectsInvalidFilter(): void
    {
        self::assertTrue($this->useCase([], new SearchInMemoryTasaRepository())
            ->execute(new SearchTasasFromUxxiCommand('2026', 'ABCDE'))
            ->isFailure());
    }

    public function testBlankCourseListsMultipleCoursesAndMakesNonGeneralSelectable(): void
    {
        $repository = new SearchInMemoryTasaRepository();
        $existing = Tasa::imported('10', 'A001', '2026-27', 'Matrícula', '10', 'Tuition');
        $existing->classifyForBudget('MATRICULA', 'CEFE');
        $repository->save($existing);
        $other = new UxxiTasaRowReadModel('20', 'B002', 'Other', 'Other', '20', '7', 'D', '550', '2026-27');
        $source = $this->createMock(UxxiTasaQueryRepositoryInterface::class);
        $source->expects(self::once())->method('findByAcademicYearAndCourse')->with('2026-27', '')->willReturn([$this->row('10', '10'), $other]);
        $result = (new SearchTasasFromUxxiUseCase($source, $repository, new NullLogger()))->execute(new SearchTasasFromUxxiCommand('2026-27', ''));
        self::assertTrue($result->isSuccess());
        self::assertCount(2, $result->getData()->getItems());
        self::assertTrue($result->getData()->getItems()[0]->isSelectable());
        self::assertSame(SearchTasaFromUxxiItemReadModel::STATUS_CHANGED, $result->getData()->getItems()[0]->getStatus());
    }

    private function row(string $amount, string $id): UxxiTasaRowReadModel
    {
        return new UxxiTasaRowReadModel(
            $id,
            'A001',
            'Matrícula',
            'Tuition',
            $amount,
            '7',
            'D',
            '550',
            '2026-27'
        );
    }

    private function useCase(array $rows, TasaRepositoryInterface $repository): SearchTasasFromUxxiUseCase
    {
        $source = $this->createMock(UxxiTasaQueryRepositoryInterface::class);
        $source->method('findByAcademicYearAndCourse')->willReturn($rows);

        return new SearchTasasFromUxxiUseCase($source, $repository, new NullLogger());
    }
}

class SearchInMemoryTasaRepository implements TasaRepositoryInterface
{
    /** @var Tasa[] */
    private $items = [];

    public function findById(string $id): ?Tasa { return null; }
    public function findByUxxiId(string $uxxiId): ?Tasa { return $this->items[$uxxiId] ?? null; }
    public function save(Tasa $tasa): void { $this->items[$tasa->getUxxiId()] = $tasa; }
    public function remove(string $id): void {}
}
