<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Create;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreatePeriodoUseCaseTest extends TestCase
{
    public function testRejectsExistingNormalizedAcademicYearBeforeCreating(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::once())->method('findByAnyoAcademico')->with('2026-27')->willReturn($this->periodo());
        $repository->expects(self::never())->method('create');
        $result = (new CreatePeriodoUseCase($repository, $this->validator()))->execute($this->command());
        self::assertSame('backoffice.periodos.messages.anyo_exists', $result->getMessage());
        self::assertTrue($result->isFailure());
    }

    public function testCreatesWhenYearDoesNotExist(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findByAnyoAcademico')->willReturn(null);
        $repository->expects(self::once())->method('create')->with(self::callback(static function (Periodo $periodo): bool {
            return $periodo->getCodnum() === null && $periodo->getDescripcion() === 'Periodo'
                && $periodo->getFechaDesde()->format('Y-m-d') === '2026-01-01' && $periodo->getAnyoAcademico() === '2026-27';
        }))->willReturn($this->periodo());
        $result = (new CreatePeriodoUseCase($repository, $this->validator()))->execute($this->command());
        self::assertTrue($result->isSuccess());
        self::assertSame('1', $result->getData()->getCodnum());
    }

    public function testReportsConcurrentDuplicate(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findByAnyoAcademico')->willReturn(null);
        $repository->method('create')->willThrowException(new DuplicatePeriodoException());
        $result = (new CreatePeriodoUseCase($repository, $this->validator()))->execute($this->command());
        self::assertSame('backoffice.periodos.messages.anyo_exists', $result->getMessage());
    }

    private function validator(): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        return $validator;
    }

    private function command(): CreatePeriodoCommand
    {
        return new CreatePeriodoCommand(' Periodo ', ' 2026-27 ', '2026-01-01', '2026-12-31');
    }

    private function periodo(): Periodo
    {
        return new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
    }
}
