<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\UseCase\Periodo\Select\PeriodoSelectUseCase;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

class PeriodoSelectUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testSelectsPersistedPeriodoAndRejectsUnknownIds(): void
    {
        $periodo = $this->createTestPeriodo('SelectPeriodo');
        $useCase = new PeriodoSelectUseCase($this->repository);

        $result = $useCase->execute($periodo->getCodnum());

        self::assertTrue($result->isSuccess());
        self::assertSame($periodo->getCodnum(), $result->getData()->getCodnum());
        self::assertSame($periodo->getDescripcion(), $result->getData()->getDescripcion());

        $missingResult = $useCase->execute('0');
        self::assertFalse($missingResult->isSuccess());
        self::assertSame('backoffice.periodos.messages.not_found', $missingResult->getMessage());
        self::assertSame('backoffice.periodos.messages.not_found', $useCase->execute(null)->getMessage());
    }
}
