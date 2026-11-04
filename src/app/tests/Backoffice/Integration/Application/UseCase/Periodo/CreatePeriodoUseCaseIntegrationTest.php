<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Integration/Application/UseCase/Periodo/CreatePeriodoUseCaseIntegrationTest.php --do-not-cache-result
class CreatePeriodoUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testCreatesAndPersistsNormalizedPeriodoInOracle(): void
    {
        $useCase = new CreatePeriodoUseCase($this->repository, $this->validator());
        $periodoData = $this->uniquePeriodoData('CreatePeriodo');
        $description = $periodoData['descripcion'];

        $result = $useCase->execute(new CreatePeriodoCommand(
            '  ' . $description . '  ',
            ' ' . $periodoData['anyoAcademico'] . ' ',
            ' ' . $periodoData['fechaDesde'] . ' ',
            ' ' . $periodoData['fechaHasta'] . ' '
        ));

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(Periodo::class, $result->getData());
        self::assertSame($description, $result->getData()->getDescripcion());
        self::assertSame($periodoData['anyoAcademico'], $result->getData()->getAnyoAcademico());
        self::assertSame($periodoData['fechaDesde'], $result->getData()->getFechaDesde()->format('Y-m-d'));
        self::assertSame($periodoData['fechaHasta'], $result->getData()->getFechaHasta()->format('Y-m-d'));
        self::assertFalse($result->getData()->isAbierto());

        $persistedPeriodo = $this->repository->findById($result->getData()->getCodnum());
        self::assertNotNull($persistedPeriodo);
        self::assertSame($description, $persistedPeriodo->getDescripcion());
        self::assertSame($periodoData['anyoAcademico'], $persistedPeriodo->getAnyoAcademico());
        self::assertSame($periodoData['fechaDesde'], $persistedPeriodo->getFechaDesde()->format('Y-m-d'));
        self::assertSame($periodoData['fechaHasta'], $persistedPeriodo->getFechaHasta()->format('Y-m-d'));
    }

    public function testRejectsMissingDescriptionAndAcademicYear(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::never())->method('create');
        $useCase = new CreatePeriodoUseCase($repository, $this->validator());

        $result = $useCase->execute(new CreatePeriodoCommand('  ', '  ', '2040-01-01', '2040-12-31'));

        self::assertFalse($result->isSuccess());
        self::assertStringContainsString('backoffice.periodos.messages.descripcion_required', $result->getMessage());
        self::assertStringContainsString('backoffice.periodos.messages.anyo_required', $result->getMessage());
    }

}
