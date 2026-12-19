<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudCursoCefeActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testSelectsAndPersistsAnActiveCefeCourse(): void
    {
        $course = $this->activeCourse('52');
        $draft = $this->createDraft($course->getAnyAnyaca());
        $tipoCodnum = $this->activeTipoFor($course->getTipoCodalf(), $course->getAnyAnyaca());
        if ($tipoCodnum === null) {
            self::markTestSkipped('No active course type exists for the selected CEFE course.');
        }
        $draft->setTipoCodnum($tipoCodnum);
        $this->solicitudes->actualizarSolicitud($draft);

        $result = (new SolicitudCursoCefeActionUseCase($this->solicitudes, $this->cursos, $this->tiposCurso))->handle(
            new SolicitudCursoCefeCommand($draft->getCodnum(), $course->getCodnum())
        );
        self::assertTrue($result->isSuccess());
        self::assertSame($course->getCodnum(), $this->solicitudes->findOneByCodnum($draft->getCodnum())->getCursoCodnum());
    }

    public function testRejectsCourseWhenNoTypeHasBeenSelected(): void
    {
        $draft = $this->createDraft();
        $result = (new SolicitudCursoCefeActionUseCase($this->solicitudes, $this->cursos, $this->tiposCurso))->handle(
            new SolicitudCursoCefeCommand($draft->getCodnum(), '999999999999')
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.tipo_curso_no_seleccionado', $result->getMessage());
    }
}
