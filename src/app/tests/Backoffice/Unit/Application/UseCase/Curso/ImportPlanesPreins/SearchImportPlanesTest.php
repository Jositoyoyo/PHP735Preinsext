<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\ImportPlanesPreins;

use Backoffice\Application\ReadModel\Plan\PlanReadModel;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsCommand;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsUseCase;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPersistenceException;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\SearchPlanesUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Domain\Repository\Uxxi\UxxiRepositoryInterface;
use PHPUnit\Framework\TestCase;

class SearchImportPlanesTest extends TestCase
{
    public function testSearchUsesOnlyTypesFromSelectedYearAndRejectsAmbiguousType(): void
    {
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$this->plan('6662')]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findAll')->willReturn([
            TipoCurso::create('1', 'A', 'Tipo', null, null, null, 'S', '48', '2025-26'),
            TipoCurso::create('2', 'B', 'Tipo', null, null, null, 'S', '48', '2026-27'),
            TipoCurso::create('3', 'C', 'Tipo', null, null, null, 'S', '48', '2026-27'),
        ]);
        $search = new SearchPlanesUseCase($this->periods(), $plans, $types);
        self::assertCount(2, $search->getCourseTypes('2026-27'));
        $item = $search->execute('1', '')->getData()['items'][0];
        self::assertFalse($item['selectable']);
        self::assertSame('backoffice.cursos.import.ambiguous_type', $item['reason']);
    }

    public function testSearchUsesYearAndOptionalCodeAndRejectsDuplicateRows(): void
    {
        $periods = $this->periods();
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->expects(self::once())->method('findByYearAndCode')->with('2026-27', null)->willReturn([$this->plan('6662'), $this->plan('6662'), $this->plan('6663')]);
        $search = new SearchPlanesUseCase($periods, $plans, $this->types());
        $items = $search->execute('1', '')->getData()['items'];
        self::assertCount(2, $items);
        self::assertFalse($items[0]['selectable']);
        self::assertTrue($items[1]['selectable']);
    }

    public function testInactiveTypeCanBeFilteredAndImported(): void
    {
        $periods = $this->periods();
        $plan = $this->plan('6662');
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$plan]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findAll')->willReturn([TipoCurso::create('1', 'A', 'Tipo', null, null, null, 'N', '48', '2026-27'), TipoCurso::create('2', 'B', 'Otro', null, null, null, 'S', '77', '2026-27')]);
        $types->expects(self::never())->method('open');
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->method('existsByImportKey')->willReturn(false);
        $courses->expects(self::once())->method('insert')->with(self::callback(static function ($course): bool { return $course->getTipoCodalf() === '48'; }));
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $search = new SearchPlanesUseCase($periods, $plans, $types);
        $result = $search->execute('1', '', '48');
        self::assertTrue($result->getData()['items'][0]['selectable']);
        self::assertSame('backoffice.cursos.import.inactive_type', $result->getData()['items'][0]['warning']);
        self::assertTrue($search->execute('1', '', '99')->isFailure());
        $import = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), $search);
        self::assertSame([], $search->execute('1', '', '77')->getData()['items']);
        self::assertTrue($import->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($plan)], '2026-27', '77'))->isFailure());
        self::assertTrue($import->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($plan)], '2026-27', '48'))->isSuccess());
    }

    public function testSearchFiltersByCodeAndMarksInactiveOrInvalidPlans(): void
    {
        $periods = $this->periods();
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $inactive = PlanReadModel::create('6662', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '77', 'Tipo', '2026-06-15', '2026-06-26', '50', 'Descripcion', 'Corta');
        $invalid = PlanReadModel::create('6662', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', null, null, '50', 'Descripcion', 'Corta');
        $plans->expects(self::once())->method('findByYearAndCode')->with('2026-27', '6662')->willReturn([$inactive, $invalid]);
        $items = (new SearchPlanesUseCase($periods, $plans, $this->types()))->execute('1', ' 6662 ')->getData()['items'];
        self::assertCount(2, $items);
        self::assertFalse($items[0]['selectable']);
        self::assertFalse($items[1]['selectable']);
    }

    public function testImportsOnlySelectedPlan(): void
    {
        $periods = $this->periods();
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $first = $this->plan('6662');
        $second = $this->plan('6663');
        $plans->method('findByYearAndCode')->with('2026-27', null)->willReturn([$first, $second]);
        $types = $this->types();
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->method('existsByImportKey')->willReturn(false);
        $courses->expects(self::once())->method('insert')->with(self::callback(static function ($course): bool {
            return $course->getCodalf() === '6663';
        }));
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $search = new SearchPlanesUseCase($periods, $plans, $types);
        $import = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), $search);
        $result = $import->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($second)], '2026-27'));
        self::assertTrue($result->isSuccess());
        self::assertSame(1, $result->getData()['created']);
    }

    public function testSelectedPlanGeneratesMultipleCoursesAndSkipsExistingOnes(): void
    {
        $periods = $this->periods();
        $plan = PlanReadModel::create('6662', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '51', 'Tipo', '2026-06-15', '2026-06-26', '50', 'Descripcion', 'Corta');
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->with('2026-27', '6662')->willReturn([$plan]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findActive')->willReturn([TipoCurso::create('1', 'AU', 'Tipo', null, null, null, 'S', '51')]);
        $types->method('findAll')->willReturn([TipoCurso::create('1', 'AU', 'Tipo', null, null, null, 'S', '51', '2026-27')]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::exactly(2))->method('existsByImportKey')->willReturnOnConsecutiveCalls(true, false);
        $courses->expects(self::once())->method('insert');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $uimp->method('findAllSemanas')->willReturn([
            (object) ['numero' => '1', 'desces' => 'SEMANAL', 'descen' => 'WEEKLY'],
            (object) ['numero' => '2', 'desces' => 'QUINCENAL', 'descen' => 'TWO-WEEK'],
        ]);
        $search = new SearchPlanesUseCase($periods, $plans, $types);
        $import = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), $search);
        $result = $import->execute(new ImportPlanesPreinsCommand('1', '6662', [SearchPlanesUseCase::selectionId($plan)], '2026-27'));
        self::assertTrue($result->isSuccess());
        self::assertSame(1, $result->getData()['created']);
        self::assertSame(1, $result->getData()['skipped']);
    }

    public function testImportRejectsMissingChangedOrUntrustedSelection(): void
    {
        $periods = $this->periods();
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$this->plan('6662')]);
        $types = $this->types();
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::never())->method('insert');
        $import = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $this->createMock(UimpRepositoryInterface::class), new PlanPeriodoFormatter(), new SearchPlanesUseCase($periods, $plans, $types));
        self::assertTrue($import->execute(new ImportPlanesPreinsCommand('1', '', [], '2026-27'))->isFailure());
        self::assertTrue($import->execute(new ImportPlanesPreinsCommand('1', '', [str_repeat('a', 64)], '2026-27'))->isFailure());
        self::assertTrue($import->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($this->plan('6662'))], '2025-26'))->isFailure());
    }

    public function testPreparesAllPlansBeforeAnyInsert(): void
    {
        $periods = $this->periods();
        $first = $this->plan('6662');
        $second = PlanReadModel::create('6663', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-03-01', '2026-03-10', '50', 'Descripcion', 'Corta');
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$first, $second]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::never())->method('insert');
        $types = $this->types();
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $useCase = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), new SearchPlanesUseCase($periods, $plans, $types));
        $this->expectException(\InvalidArgumentException::class);
        $useCase->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($first), SearchPlanesUseCase::selectionId($second)], '2026-27'));
    }

    public function testFailureAfterFirstInsertReportsPersistenceFailure(): void
    {
        $periods = $this->periods();
        $first = $this->plan('6662');
        $second = $this->plan('6663');
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$first, $second]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->method('existsByImportKey')->willReturn(false);
        $calls = 0;
        $courses->expects(self::exactly(2))->method('insert')->willReturnCallback(static function () use (&$calls): void {
            if (++$calls === 2) { throw new \RuntimeException('database details'); }
        });
        $types = $this->types();
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $useCase = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), new SearchPlanesUseCase($periods, $plans, $types));
        $this->expectException(ImportPlanesPersistenceException::class);
        $useCase->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($first), SearchPlanesUseCase::selectionId($second)], '2026-27'));
    }

    /** @dataProvider calendarMonths */
    public function testCanPrepareCourseForEveryMonth(int $month): void
    {
        $date = sprintf('2026-%02d-05', $month);
        $plan = PlanReadModel::create('6662', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', $date, $date, '50', 'Descripcion', 'Corta');
        $months = [];
        foreach (range(1, 12) as $number) { $months[] = (object) ['mes' => (string) $number, 'desces' => 'mes' . $number, 'descen' => 'month' . $number]; }
        $ranges = (new PlanPeriodoFormatter())->formatearSimple($plan, $months);
        self::assertSame((string) $month, $ranges[0]->mes);
        self::assertStringContainsString('mes' . $month, $ranges[0]->nomes);
        self::assertStringContainsString('month' . $month, $ranges[0]->nomen);
    }

    public function calendarMonths(): array
    {
        return array_map(static function ($month): array { return [$month]; }, range(1, 12));
    }

    public function testPreparesRangeAcrossYears(): void
    {
        $plan = PlanReadModel::create('6662', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-12-29', '2027-01-05', '50', 'Descripcion', 'Corta');
        $months = [(object) ['mes' => '12', 'desces' => 'diciembre', 'descen' => 'December'], (object) ['mes' => '1', 'desces' => 'enero', 'descen' => 'January']];
        $range = (new PlanPeriodoFormatter())->formatearSimple($plan, $months)[0];
        self::assertStringContainsString('29 de diciembre de 2026 al 5 de enero de 2027', $range->nomes);
        self::assertStringContainsString('December 29, 2026 to January 5, 2027', $range->nomen);
    }

    private function periods(): PeriodoRepositoryInterface
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn(new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-02-01'), '2026-27', true));
        return $repository;
    }

    private function types(): TipoCursoRepositoryInterface
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findActive')->willReturn([TipoCurso::create('1', 'AU', 'Tipo', null, null, null, 'S', '48')]);
        $repository->method('findAll')->willReturn([TipoCurso::create('1', 'AU', 'Tipo', null, null, null, 'S', '48', '2026-27')]);
        return $repository;
    }

    private function plan(string $code): PlanReadModel
    {
        return PlanReadModel::create($code, 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-06-15', '2026-06-26', '50', 'Descripcion', 'Corta');
    }
}
