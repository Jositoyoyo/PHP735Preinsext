<?php

namespace Tests\Backoffice\Integration\Application\UseCase\Periodo;

use Backoffice\Application\ReadModel\Periodo\PeriodoListResultReadModel;
use Backoffice\Application\UseCase\Periodo\Listing\ListPeriodosUseCase;
use Backoffice\Application\UseCase\Periodo\Listing\PeriodoListCriteria;
use Tests\Backoffice\Integration\Support\Periodo\OraclePeriodoIntegrationTestCase;

class ListPeriodosUseCaseIntegrationTest extends OraclePeriodoIntegrationTestCase
{
    public function testListsPersistedPeriodoFromOracle(): void
    {
        $periodo = $this->createTestPeriodo('ListPeriodo');
        $useCase = new ListPeriodosUseCase($this->listRepository);

        $result = $useCase->execute(new PeriodoListCriteria());

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(PeriodoListResultReadModel::class, $result->getData());

        $matchingPeriodos = array_values(array_filter(
            $result->getData()->getItems(),
            function ($item) use ($periodo) {
                return $item->getCodnum() === $periodo->getCodnum();
            }
        ));

        self::assertCount(1, $matchingPeriodos, 'The newly created periodo should appear in the Oracle listing.');
        self::assertSame($periodo->getDescripcion(), $matchingPeriodos[0]->getDescripcion());
        self::assertSame($periodo->getAnyoAcademico(), $matchingPeriodos[0]->getAnyoAcademico());
        self::assertFalse($matchingPeriodos[0]->isAbierto());
    }
}
