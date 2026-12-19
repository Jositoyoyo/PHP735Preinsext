<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Update;

use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;

class UpdatePeriodoUseCaseTest extends TestCase
{
    /** @dataProvider submittedYears */
    public function testUpdateAcceptsAvailableAcademicYear(string $submitted): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($period);
        $repository->expects(self::once())->method('update')->with(self::callback(static function (Periodo $updated) use ($submitted): bool {
            return $updated->getCodnum() === '1' && $updated->getDescripcion() === 'Actualizado' && $updated->getAnyoAcademico() === $submitted;
        }))->willReturn($period);
        $command = new UpdatePeriodoCommand('Actualizado', $submitted, '2026-01-01', '2026-12-31');
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute('1', $command);
        self::assertTrue($result->isSuccess());
    }

    public function submittedYears(): array
    {
        return [['2026-27'], ['2028-29']];
    }

    /** @dataProvider blockedYears */
    public function testChangedYearIsRejectedWhenUnavailable(bool $hasTypes, bool $duplicate, string $message): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $other = new Periodo('2', 'Otro', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2028-29', false);
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($period);
        $repository->method('hasTiposCurso')->with('2026-27')->willReturn($hasTypes);
        $repository->method('findByAnyoAcademico')->willReturn($duplicate ? $other : null);
        $repository->expects(self::never())->method('update');
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute('1', new UpdatePeriodoCommand('Periodo', '2028-29', '2026-01-01', '2026-12-31'));
        self::assertSame($message, $result->getMessage());
    }

    public function blockedYears(): array
    {
        return [[true, false, 'backoffice.periodos.messages.anyo_has_types'], [false, true, 'backoffice.periodos.messages.anyo_exists']];
    }

    public function testOtherFieldsCanBeEditedWhenPeriodHasTypes(): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($period);
        $repository->expects(self::never())->method('hasTiposCurso');
        $repository->expects(self::once())->method('update')->with(self::callback(static function (Periodo $updated): bool {
            return $updated->getCodnum() === '1' && $updated->getDescripcion() === 'Nuevo' && $updated->getAnyoAcademico() === '2026-27';
        }))->willReturn($period);
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute('1', new UpdatePeriodoCommand('Nuevo', '2026-27', '2026-01-01', '2026-12-31'));
        self::assertTrue($result->isSuccess());
    }

    public function testConcurrentTypeCreationIsReported(): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($period);
        $repository->method('update')->willThrowException(new PeriodoTieneTiposCursoException());
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute('1', new UpdatePeriodoCommand('Periodo', '2028-29', '2026-01-01', '2026-12-31'));
        self::assertSame('backoffice.periodos.messages.anyo_has_types', $result->getMeta()['errors']['anyo_academico']);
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
