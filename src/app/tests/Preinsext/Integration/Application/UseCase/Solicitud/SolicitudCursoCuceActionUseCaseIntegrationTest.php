<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudCursoCuceActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testPersistsValidAlternativeCuceDates(): void
    {
        $draft = $this->createDraft();
        $tipo = $this->activeTipoFor('51', $draft->getAnyAnyaca());
        if ($tipo === null) { self::markTestSkipped('No active CUCE type for the test academic year.'); }
        $draft->setTipoCodnum($tipo);
        $this->solicitudes->actualizarSolicitud($draft);
        $start = new \DateTimeImmutable('+10 days');
        $end = new \DateTimeImmutable('+17 days');
        $result = (new SolicitudCursoCuceActionUseCase($this->solicitudes, $this->cursos, $this->validator(), $this->tiposCurso))->handle(
            new SolicitudCursoCuceCommand(
                $draft->getCodnum(),
                '',
                'S',
                $start->format('Y-m-d'),
                $end->format('Y-m-d')
            )
        );

        self::assertTrue($result->isSuccess());
        $persisted = $this->solicitudes->findOneByCodnum($draft->getCodnum());
        self::assertSame('S', $persisted->getOtraFecha());
        self::assertSame($start->format('Y-m-d'), $persisted->getOtraFini()->format('Y-m-d'));
        self::assertSame($end->format('Y-m-d'), $persisted->getOtraFfin()->format('Y-m-d'));
    }

    public function testRejectsEmptyCourseSelection(): void
    {
        $draft = $this->createDraft();
        $result = (new SolicitudCursoCuceActionUseCase($this->solicitudes, $this->cursos, $this->validator(), $this->tiposCurso))->handle(
            new SolicitudCursoCuceCommand($draft->getCodnum(), '', '', '', '')
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertNull($this->solicitudes->findOneByCodnum($draft->getCodnum())->getCursoCodnum());
    }

    public function testRejectsCourseThatDoesNotExistInOracle(): void
    {
        $draft = $this->createDraft();
        $tipo = $this->activeTipoFor('51', $draft->getAnyAnyaca());
        if ($tipo === null) { self::markTestSkipped('No active CUCE type for the test academic year.'); }
        $draft->setTipoCodnum($tipo);
        $this->solicitudes->actualizarSolicitud($draft);
        $result = (new SolicitudCursoCuceActionUseCase($this->solicitudes, $this->cursos, $this->validator(), $this->tiposCurso))->handle(
            new SolicitudCursoCuceCommand($draft->getCodnum(), '999999999999', '', '', '')
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.curso_no_encontrado', $result->getMessage());
    }
}
