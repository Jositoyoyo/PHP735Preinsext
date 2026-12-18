<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

class UpdatePeriodoUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testUpdatesAndPersistsNormalizedPeriodoInOracle(): void
    {
        $periodo = $this->createTestPeriodo('UpdatePeriodo');
        $updatedData = $this->uniquePeriodoData('UpdatedPeriodo');
        $description = $updatedData['descripcion'];
        $useCase = new UpdatePeriodoUseCase($this->repository, $this->validator());

        $result = $useCase->execute($periodo->getCodnum(), new UpdatePeriodoCommand(
            '  ' . $description . '  ',
            ' ' . $updatedData['anyoAcademico'] . ' ',
            ' ' . $updatedData['fechaDesde'] . ' ',
            ' ' . $updatedData['fechaHasta'] . ' '
        ));

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(Periodo::class, $result->getData());
        self::assertSame($description, $result->getData()->getDescripcion());
        self::assertSame($updatedData['anyoAcademico'], $result->getData()->getAnyoAcademico());
        self::assertSame($updatedData['fechaDesde'], $result->getData()->getFechaDesde()->format('Y-m-d'));
        self::assertSame($updatedData['fechaHasta'], $result->getData()->getFechaHasta()->format('Y-m-d'));

        $persistedPeriodo = $this->repository->findById($periodo->getCodnum());
        self::assertNotNull($persistedPeriodo);
        self::assertSame($description, $persistedPeriodo->getDescripcion());
        self::assertSame($updatedData['anyoAcademico'], $persistedPeriodo->getAnyoAcademico());

        $invalid = $useCase->execute($periodo->getCodnum(), new UpdatePeriodoCommand(
            '  ', '  ', $updatedData['fechaDesde'], $updatedData['fechaHasta']
        ));
        self::assertFalse($invalid->isSuccess());
        self::assertStringContainsString('backoffice.periodos.messages.descripcion_required', $invalid->getMessage());
        self::assertStringContainsString('backoffice.periodos.messages.anyo_required', $invalid->getMessage());

        $unchangedPeriodo = $this->repository->findById($periodo->getCodnum());
        self::assertNotNull($unchangedPeriodo);
        self::assertSame($description, $unchangedPeriodo->getDescripcion());
        self::assertSame($updatedData['anyoAcademico'], $unchangedPeriodo->getAnyoAcademico());
    }

    public function testRejectsUpdateForUnknownPeriodo(): void
    {
        $useCase = new UpdatePeriodoUseCase($this->repository, $this->validator());

        $result = $useCase->execute('0', new UpdatePeriodoCommand(
            'Periodo inexistente', '2041-42', '2041-01-01', '2041-12-31'
        ));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.periodos.messages.not_found', $result->getMessage());
    }
}
