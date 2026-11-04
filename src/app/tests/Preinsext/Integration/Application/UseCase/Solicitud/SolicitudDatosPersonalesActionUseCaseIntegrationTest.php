<?php

namespace Tests\Preinsext\Integration\Application\UseCase\Solicitud;

use Preinsext\Application\UseCase\Solicitud\DatosPersonales\SolicitudDatosPersonalesActionUseCase;
use Preinsext\Application\UseCase\Solicitud\DatosPersonales\SolicitudDatosPersonalesCommand;
use Tests\Preinsext\Integration\Support\Solicitud\OracleSolicitudIntegrationTestCase;

class SolicitudDatosPersonalesActionUseCaseIntegrationTest extends OracleSolicitudIntegrationTestCase
{
    public function testValidatesAndPersistsPersonalData(): void
    {
        $draft = $this->createDraft();
        $data = [
            'tipodoc' => $draft->getTipodoc(), 'numdoc' => $draft->getNumdoc(),
            'nombre' => 'Ana', 'apellidos' => 'Prueba Integracion', 'sexo' => 'D',
            'datnacto' => '2000-01-01', 'pai_nacional' => 'ES', 'ocupacion' => 'Estudiante',
            'domdom' => 'Calle de prueba', 'pai_dom' => 'ES', 'prvdom' => '28', 'cpodom' => '28001',
            'pre_telefono' => '34', 'telefono' => '910000000', 'pre_movil' => '34', 'movil' => '600000000',
            'email' => 'integration@example.test', 'email_confirmacion' => 'integration@example.test',
            'nivel_espanol' => 'B2', 'justi_estudio' => 'S', 'tiempo_estudio' => '2', 'como_conoce' => 'web',
        ];
        $result = (new SolicitudDatosPersonalesActionUseCase($this->validator(), $this->solicitudes))->handle(
            new SolicitudDatosPersonalesCommand($data, $draft->getCodnum())
        );

        self::assertTrue($result->isSuccess(), $result->getMessage());
        $persisted = $this->solicitudes->findOneByCodnum($draft->getCodnum());
        self::assertSame('Ana', $persisted->getNombre());
        self::assertSame('Prueba Integracion', $persisted->getApellidos());
        self::assertSame('integration@example.test', $persisted->getEmail());
        self::assertSame('2000-01-01', $persisted->getDatnacto()->format('Y-m-d'));
    }

    public function testRejectsInvalidPersonalDataWithoutPersistingIt(): void
    {
        $draft = $this->createDraft();
        $data = [
            'nombre' => '', 'apellidos' => '', 'sexo' => 'X', 'datnacto' => '2099-01-01',
            'pai_nacional' => '', 'ocupacion' => '', 'domdom' => '', 'pai_dom' => '',
            'prvdom' => '', 'cpodom' => '', 'pre_telefono' => '', 'telefono' => '',
            'pre_movil' => '', 'movil' => '', 'email' => 'bad-email', 'email_confirmacion' => 'different@example.test',
            'nivel_espanol' => '', 'justi_estudio' => '', 'tiempo_estudio' => '', 'como_conoce' => '',
        ];
        $result = (new SolicitudDatosPersonalesActionUseCase($this->validator(), $this->solicitudes))->handle(
            new SolicitudDatosPersonalesCommand($data, $draft->getCodnum())
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('common.datos_no_validos', $result->getMessage());
        self::assertNull($this->solicitudes->findOneByCodnum($draft->getCodnum())->getNombre());
    }
}
