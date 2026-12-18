<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Update;

use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Base\Shared\Application\Validation\ValidatorFactory;

class UpdatePeriodoUseCaseTest extends TestCase
{
    public function testInvalidEditDoesNotCheckDuplicateOrUpdate(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($this->periodo('1'));
        $repository->expects(self::never())->method('findByAnyoAcademico');
        $repository->expects(self::never())->method('update');
        $result = (new UpdatePeriodoUseCase($repository, ValidatorFactory::create()))->execute(
            '1', new UpdatePeriodoCommand('Periodo', '2026', '2026-01-01', '2026-12-31')
        );
        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.periodos.messages.anyo_invalid', $result->getMeta()['errors']['anyo_academico']);
    }

    /** @dataProvider cases */
    public function testChecksExistingYear(?string $matchingId, bool $race, bool $expectedSuccess): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn($this->periodo('1'));
        $repository->expects(self::once())->method('findByAnyoAcademico')->with('2026-27')
            ->willReturn($matchingId === null ? null : $this->periodo($matchingId));
        $update = $repository->expects($matchingId === '2' ? self::never() : self::once())->method('update');
        if ($race) {
            $update->willThrowException(new DuplicatePeriodoException());
        }
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $result = (new UpdatePeriodoUseCase($repository, $validator))->execute(
            '1', new UpdatePeriodoCommand('Periodo', ' 2026-27 ', '2026-01-01', '2026-12-31')
        );
        self::assertSame($expectedSuccess, $result->isSuccess());
        if (!$expectedSuccess) {
            self::assertSame('backoffice.periodos.messages.anyo_exists', $result->getMessage());
        }
    }

    public function cases(): array
    {
        return ['same period' => ['1', false, true], 'new year' => [null, false, true], 'other period' => ['2', false, false], 'concurrent duplicate' => [null, true, false]];
    }

    private function periodo(string $id): Periodo
    {
        return new Periodo($id, 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
    }
}
