<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\Create;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaUseCase;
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
}
