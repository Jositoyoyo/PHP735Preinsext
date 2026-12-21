<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\Create;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaUseCase;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;

class CreateTasaUseCaseTest extends TestCase
{
    public function testManualCourseCodeIsAlwaysMna(): void
    {
        $repository = $this->createMock(TasaRepositoryInterface::class);
        $repository->expects(self::once())->method('save')->with(self::callback(static function ($tasa): bool {
            return $tasa->getCursoCodigo() === 'MNA';
        }));
        $command = new CreateTasaCommand('OTHER', '2026-27', 'Tasa', '10', 'Fee', 'OTRO', 'GENERAL');
        self::assertTrue((new CreateTasaUseCase($repository, ValidatorFactory::create()))->execute($command)->isSuccess());
    }

    /** @dataProvider amountCases */
    public function testAmountIsValidatedBeforeSaving(string $operation, string $amount, bool $valid): void
    {
        $repository = $this->createMock(TasaRepositoryInterface::class);
        $repository->expects($valid ? self::once() : self::never())->method('save');
        if ($operation === 'update') {
            $repository->method('findById')->willReturn(Tasa::manual('MNA', '2026-27', 'Tasa', '10', 'Fee', null, 'OTRO', 'GENERAL'));
            $command = new UpdateTasaCommand('MNA', '2026-27', 'Tasa', $amount, 'Fee', 'OTRO', 'GENERAL');
            $result = (new UpdateTasaUseCase($repository, ValidatorFactory::create()))->execute('1', $command);
        } else {
            $command = new CreateTasaCommand('MNA', '2026-27', 'Tasa', $amount, 'Fee', 'OTRO', 'GENERAL');
            $result = (new CreateTasaUseCase($repository, ValidatorFactory::create()))->execute($command);
        }
        self::assertSame($valid, $result->isSuccess());
    }

    public function amountCases(): array
    {
        return [['create', '0', true], ['update', '0', true], ['create', '-8', false], ['update', '-0,01', false]];
    }
}
