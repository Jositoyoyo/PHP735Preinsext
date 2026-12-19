<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoActionUseCase;
use Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudTipoCursoActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testSelectsAndPersistsActiveCourseType(): void
    {
        $draft = $this->createDraft();
        $tipoCodnum = $this->activeTipoFor('51', $draft->getAnyAnyaca());
        if ($tipoCodnum === null) {
            self::markTestSkipped('No active CUCE course type is available in Oracle.');
        }

        $result = (new SolicitudTipoCursoActionUseCase($this->solicitudes, $this->tiposCurso))->handle(
            new SolicitudTipoCursoCommand($draft->getCodnum(), $tipoCodnum)
        );
        self::assertTrue($result->isSuccess());

        $persisted = $this->solicitudes->findOneByCodnum($draft->getCodnum());
        self::assertSame($tipoCodnum, $persisted->getTipoCodnum());
    }

    public function testRejectsUnknownTypeWithoutChangingDraft(): void
    {
        $draft = $this->createDraft();
        $result = (new SolicitudTipoCursoActionUseCase($this->solicitudes, $this->tiposCurso))->handle(
            new SolicitudTipoCursoCommand($draft->getCodnum(), '999999999999')
        );
        self::assertFalse($result->isSuccess());
        self::assertSame('common.tipo_curso_no_encontrado', $result->getMessage());
        self::assertNull($this->solicitudes->findOneByCodnum($draft->getCodnum())->getTipoCodnum());
    }
}
