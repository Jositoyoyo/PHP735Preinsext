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
    public function testImportsMultiplePlansWithTheirLocalizedNames(): void
    {
        $periods = $this->periods();
        $first = $this->plan('6662');
        $second = PlanReadModel::create('6663', 'STE', 'Segundo', 'Second', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-06-15', '2026-06-26', '50', null, null);
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$first, $second]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::exactly(2))->method('existsByImportKey')->withConsecutive(
            ['6662', '2', '6', '2026', '2026-27', '1'],
            ['6663', '2', '6', '2026', '2026-27', '1']
        )->willReturn(false);
        $courses->expects(self::exactly(2))->method('insert')->withConsecutive(
            [self::callback(static function ($course): bool { return $course->getCodalf() === '6662' && $course->getTipoCursoCodnum() === '1' && $course->getNomes() === 'CURSO Nombre' && $course->getNomen() === 'COURSE Name' && $course->getDesces() === 'CURSO del 15 al 26 de junio de 2026' && $course->getDescen() === 'COURSE from June 15 to 26, 2026'; })],
            [self::callback(static function ($course): bool { return $course->getCodalf() === '6663' && $course->getTipoCursoCodnum() === '1' && $course->getNomes() === 'CURSO Segundo' && $course->getNomen() === 'COURSE Second'; })]
        );
        $types = $this->types();
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $useCase = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), new SearchPlanesUseCase($periods, $plans, $types));
        $result = $useCase->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($first), SearchPlanesUseCase::selectionId($second)], '2026-27'));
        self::assertSame(2, $result->getData()['created']);
        self::assertSame([], $result->getData()['failures']);
    }

    public function testSearchUsesOnlyTypesFromSelectedYearAndRejectsAmbiguousType(): void
    {
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$this->plan('6662')]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findAll')->willReturn([
            TipoCurso::create('1', 'Tipo', null, null, null, 'S', '48', '2025-26'),
            TipoCurso::create('2', 'Tipo', null, null, null, 'S', '48', '2026-27'),
            TipoCurso::create('3', 'Tipo', null, null, null, 'S', '48', '2026-27'),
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
        $types->method('findAll')->willReturn([TipoCurso::create('1', 'Tipo', null, null, null, 'N', '48', '2026-27'), TipoCurso::create('2', 'Otro', null, null, null, 'S', '77', '2026-27')]);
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
        $types->method('findActive')->willReturn([TipoCurso::create('1', 'Tipo', null, null, null, 'S', '51')]);
        $types->method('findAll')->willReturn([TipoCurso::create('1', 'Tipo', null, null, null, 'S', '51', '2026-27')]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::exactly(2))->method('existsByImportKey')->willReturnOnConsecutiveCalls(true, false);
        $courses->expects(self::once())->method('insert')->with(self::callback(static function ($course): bool {
            return $course->getDesces() === 'CURSO del 15 al 26 de junio de 2026'
                && $course->getDescen() === 'COURSE from June 15 to 26, 2026';
        }));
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

    public function testInvalidPlanDoesNotPreventOtherImports(): void
    {
        $periods = $this->periods();
        $first = $this->plan('6662');
        $second = PlanReadModel::create('6663', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-03-01', '2026-03-10', '50', 'Descripcion', 'Corta');
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$first, $second]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->method('existsByImportKey')->willReturn(false);
        $courses->expects(self::once())->method('insert');
        $types = $this->types();
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $useCase = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), new SearchPlanesUseCase($periods, $plans, $types));
        $result = $useCase->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($first), SearchPlanesUseCase::selectionId($second)], '2026-27'));
        self::assertSame(1, $result->getData()['created']);
        self::assertSame('6663', $result->getData()['failures'][0]['code']);
    }

    public function testFailureDoesNotPreventLaterCoursesFromBeingImported(): void
    {
        $periods = $this->periods();
        $first = $this->plan('6662');
        $second = $this->plan('6663');
        $third = $this->plan('6664');
        $plans = $this->createMock(UxxiRepositoryInterface::class);
        $plans->method('findByYearAndCode')->willReturn([$first, $second, $third]);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->method('existsByImportKey')->willReturn(false);
        $calls = 0;
        $courses->expects(self::exactly(3))->method('insert')->willReturnCallback(static function () use (&$calls): void {
            if (++$calls === 2) { throw new \RuntimeException('ORA-20104 (ORA-02291: private details)'); }
        });
        $types = $this->types();
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findAllMeses')->willReturn([(object) ['mes' => '6', 'desces' => 'junio', 'descen' => 'June']]);
        $useCase = new ImportPlanesPreinsUseCase($periods, $plans, $courses, $types, $uimp, new PlanPeriodoFormatter(), new SearchPlanesUseCase($periods, $plans, $types));
        $result = $useCase->execute(new ImportPlanesPreinsCommand('1', '', [SearchPlanesUseCase::selectionId($first), SearchPlanesUseCase::selectionId($second), SearchPlanesUseCase::selectionId($third)], '2026-27'));
        self::assertSame(2, $result->getData()['created']);
        self::assertSame([['code' => '6663', 'oracle_codes' => ['ORA-20104', 'ORA-02291']]], $result->getData()['failures']);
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
        self::assertSame('CURSO Nombre', $ranges[0]->nomes);
        self::assertSame('COURSE Name', $ranges[0]->nomen);
        $descriptions = (new PlanPeriodoFormatter())->descripcionesCurso($date, $date, $months);
        self::assertStringContainsString('mes' . $month, $descriptions['desces']);
        self::assertStringContainsString('month' . $month, $descriptions['descen']);
    }

    public function calendarMonths(): array
    {
        return array_map(static function ($month): array { return [$month]; }, range(1, 12));
    }

    public function testPreparesRangeAcrossYears(): void
    {
        $plan = PlanReadModel::create('6662', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-12-29', '2027-01-05', '50', 'Descripcion', 'Corta');
        $months = [(object) ['mes' => '12', 'desces' => 'diciembre', 'descen' => 'December'], (object) ['mes' => '1', 'desces' => 'enero', 'descen' => 'January']];
        $range = (new PlanPeriodoFormatter())->descripcionesCurso('2026-12-29', '2027-01-05', $months);
        self::assertStringContainsString('29 de diciembre de 2026 al 5 de enero de 2027', $range['desces']);
        self::assertStringContainsString('December 29, 2026 to January 5, 2027', $range['descen']);
    }

    public function testDescriptionsAcrossMonths(): void
    {
        $months = [(object) ['mes' => '3', 'desces' => 'marzo', 'descen' => 'March'], (object) ['mes' => '4', 'desces' => 'abril', 'descen' => 'April']];
        $descriptions = (new PlanPeriodoFormatter())->descripcionesCurso('2027-03-08', '2027-04-02', $months);
        self::assertSame('CURSO del 8 de marzo al 2 de abril de 2027', $descriptions['desces']);
        self::assertSame('COURSE from March 8 to April 2, 2027', $descriptions['descen']);
    }

    public function testCuceKeepsWeeklyNamesAndDates(): void
    {
        $plan = PlanReadModel::create('653I', 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2022-23', '51', 'Tipo', '2022-03-14', '2022-03-25', '50', null, null);
        $months = [(object) ['mes' => '3', 'desces' => 'marzo', 'descen' => 'March']];
        $weeks = [(object) ['numero' => '1', 'desces' => 'SEMANAL', 'descen' => 'ONE-WEEK']];
        $ranges = (new PlanPeriodoFormatter())->formatear($plan, $weeks, $months);
        self::assertCount(1, $ranges);
        self::assertSame('CURSO SEMANAL del 14 al 18 de marzo de 2022', $ranges[0]->nomes);
        self::assertSame('ONE-WEEK COURSE from March 14 to 18, 2022', $ranges[0]->nomen);
        self::assertSame('18/03/22', $ranges[0]->fecha_fin);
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
        $repository->method('findActive')->willReturn([TipoCurso::create('1', 'Tipo', null, null, null, 'S', '48')]);
        $repository->method('findAll')->willReturn([TipoCurso::create('1', 'Tipo', null, null, null, 'S', '48', '2026-27')]);
        return $repository;
    }

    private function plan(string $code): PlanReadModel
    {
        return PlanReadModel::create($code, 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-06-15', '2026-06-26', '50', 'Descripcion', 'Corta');
    }
}
