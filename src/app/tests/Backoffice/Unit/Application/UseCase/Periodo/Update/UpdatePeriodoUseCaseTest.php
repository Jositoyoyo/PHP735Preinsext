<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Update;

use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;

class UpdatePeriodoUseCaseTest extends TestCase
{
    /** @dataProvider submittedYears */
    public function testUpdatePreservesExistingAcademicYear(?string $submitted): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($period);
        $repository->expects(self::never())->method('findByAnyoAcademico');
        $repository->expects(self::once())->method('update')->with('1', 'Actualizado', '2026-01-01', '2026-12-31', '2026-27');
        $command = new UpdatePeriodoCommand('Actualizado', $submitted, '2026-01-01', '2026-12-31');
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute('1', $command);
        self::assertTrue($result->isSuccess());
    }

    public function submittedYears(): array
    {
        return [['2026-27'], ['2028-29'], [null]];
    }

    public function testInvalidEditDoesNotUpdate(): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($period);
        $repository->expects(self::never())->method('update');
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute(
            '1', new UpdatePeriodoCommand('', '2028-29', '2026-01-01', '2026-12-31')
        );
        self::assertTrue($result->isFailure());
        self::assertArrayHasKey('descripcion', $result->getMeta()['errors']);
    }
}
