<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoUseCase;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

class OpenPeriodoUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testOpensPeriodoAndRejectsAnotherOpenPeriodo(): void
    {
        $useCase = new OpenPeriodoUseCase($this->repository);
        self::assertSame('backoffice.periodos.messages.not_found', $useCase->execute(
            new OpenPeriodoCommand('0')
        )->getMessage());

        $previousOpenPeriodoId = $this->captureOpenPeriodoState();
        $periodo = $this->createTestPeriodo('OpenPeriodo');
        $this->registerPeriodoForOpenStateRestore($periodo->getCodnum());

        if ($previousOpenPeriodoId !== null) {
            $this->repository->close($previousOpenPeriodoId);
        }

        $result = $useCase->execute(new OpenPeriodoCommand($periodo->getCodnum()));

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->getData());
        $openedPeriodo = $this->repository->findById($periodo->getCodnum());
        self::assertNotNull($openedPeriodo);
        self::assertTrue($openedPeriodo->isAbierto());

        $blockedPeriodo = $this->createTestPeriodo('OpenPeriodoBlocked');
        $blockedResult = $useCase->execute(new OpenPeriodoCommand($blockedPeriodo->getCodnum()));
        self::assertFalse($blockedResult->isSuccess());
        self::assertSame('backoffice.periodos.messages.open_period_exists', $blockedResult->getMessage());

        $stillClosedPeriodo = $this->repository->findById($blockedPeriodo->getCodnum());
        self::assertNotNull($stillClosedPeriodo);
        self::assertFalse($stillClosedPeriodo->isAbierto());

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
