<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\ImportPlanesPreins;

use Backoffice\Application\ReadModel\Plan\PlanReadModel;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsCommand;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsUseCase;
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
        return $repository;
    }

    private function plan(string $code): PlanReadModel
    {
        return PlanReadModel::create($code, 'STE', 'Nombre', 'Name', '1', '2', 'Centro', '2026-27', '48', 'Tipo', '2026-06-15', '2026-06-26', '50', 'Descripcion', 'Corta');
    }
}
