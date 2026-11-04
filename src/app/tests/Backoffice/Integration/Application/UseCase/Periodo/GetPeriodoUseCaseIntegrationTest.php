<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\ReadModel\Periodo\PeriodoDetailReadModel;
use Backoffice\Application\UseCase\Periodo\Get\GetPeriodoUseCase;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

class GetPeriodoUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testReturnsPersistedPeriodoDetailAndRejectsUnknownId(): void
    {
        $periodo = $this->createTestPeriodo('GetPeriodo');
        $useCase = new GetPeriodoUseCase($this->detailRepository);

        $result = $useCase->execute($periodo->getCodnum());

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(PeriodoDetailReadModel::class, $result->getData());
        self::assertSame($periodo->getCodnum(), $result->getData()->getCodnum());
        self::assertSame($periodo->getDescripcion(), $result->getData()->getDescripcion());
        self::assertSame($periodo->getAnyoAcademico(), $result->getData()->getAnyoAcademico());
        self::assertFalse($result->getData()->isAbierto());

        $missingResult = $useCase->execute('0');
        self::assertFalse($missingResult->isSuccess());
        self::assertSame('backoffice.periodos.messages.not_found', $missingResult->getMessage());
    }
}
