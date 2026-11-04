<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\UseCase\Periodo\Close\ClosePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Close\ClosePeriodoUseCase;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

class ClosePeriodoUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testClosesOpenPeriodoAndPersistsStateInOracle(): void
    {
        $previousOpenPeriodoId = $this->captureOpenPeriodoState();
        $periodo = $this->createTestPeriodo('ClosePeriodo');
        $this->registerPeriodoForOpenStateRestore($periodo->getCodnum());

        // Open through the Oracle repository to establish the use case precondition.
        $this->repository->open($periodo->getCodnum());
        $openPeriodo = $this->repository->findById($periodo->getCodnum());
        self::assertNotNull($openPeriodo);
        self::assertTrue($openPeriodo->isAbierto());

        $useCase = new ClosePeriodoUseCase($this->repository);
        $missingResult = $useCase->execute(new ClosePeriodoCommand('0'));
        self::assertFalse($missingResult->isSuccess());
        self::assertSame('backoffice.periodos.messages.not_found', $missingResult->getMessage());

        $result = $useCase->execute(new ClosePeriodoCommand($periodo->getCodnum()));

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->getData());
        $closedPeriodo = $this->repository->findById($periodo->getCodnum());
        self::assertNotNull($closedPeriodo);
        self::assertFalse($closedPeriodo->isAbierto());

        if ($previousOpenPeriodoId !== null) {
            $previousPeriodo = $this->repository->findById($previousOpenPeriodoId);
            self::assertNotNull($previousPeriodo);
            self::assertFalse($previousPeriodo->isAbierto());
        }

        $this->restoreOpenPeriodoState();
        $restoredOpenPeriodos = $this->repository->findOpen();
        if ($previousOpenPeriodoId === null) {
            self::assertCount(0, $restoredOpenPeriodos);
        } else {
            self::assertCount(1, $restoredOpenPeriodos);
            self::assertSame($previousOpenPeriodoId, $restoredOpenPeriodos[0]->getCodnum());
        }
    }
}
