<?php

namespace Tests\Preinsext\Unit\Domain\Entity;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudTest extends TestCase
{
    public function testNuevaSolicitudStoresInitialIdentityData(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF001');

        self::assertSame('NIF', $solicitud->getTipodoc());
        self::assertSame('12345678Z', $solicitud->getNumdoc());
        self::assertSame('REF001', $solicitud->getReferencia());
    }

    public function testCompletionMethodsReflectFinishedRegistration(): void
    {
        $solicitud = $this->completeSolicitud();

        self::assertTrue($solicitud->tipoCursoCompletado());
        self::assertTrue($solicitud->cursoCompletado());
        self::assertTrue($solicitud->alojamientoCompletado());
        self::assertTrue($solicitud->datosPersonalesCompletado());
        self::assertTrue($solicitud->documentacionCompletado());
        self::assertTrue($solicitud->registroCompletado());
        self::assertSame('ana@example.test', $solicitud->getEmailConfirmacion());
    }

    public function testMissingPersonalDataPreventsRegistration(): void
    {
        $solicitud = $this->completeSolicitud();
        $solicitud->setDatosPersonales(
            'Ana',
            '',
            'M',
            '2000-01-01',
            'ES',
            'Estudiante',
            'Calle Mayor',
            'ES',
            '28',
            '28001',
            '+34',
            '910000000',
            '+34',
            '600000000',
            'ana@example.test',
            'B2',
            'S',
            '2',
            'web'
        );

        self::assertFalse($solicitud->datosPersonalesCompletado());
        self::assertFalse($solicitud->registroCompletado());
        self::assertSame('', $solicitud->getEmailConfirmacion());
    }

    public function testAlojamientoCanBeCompletedByDecliningAccommodation(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setAlojamiento(null, null, null, null, null, 'S');

        self::assertTrue($solicitud->alojamientoCompletado());
    }

    public function testResetMethodsClearCourseAlternativeDateAndAccommodation(): void
    {
        $solicitud = $this->completeSolicitud();
        $solicitud->setOtraFechaCurso('2030-07-01', '2030-07-15');

        $solicitud->resetOtraFecha();
        $solicitud->resetDatosAlojamiento();

        self::assertNull($solicitud->getOtraFecha());
        self::assertNull($solicitud->getOtraFini());
        self::assertNull($solicitud->getOtraFfin());
        self::assertNull($solicitud->getAlojCheck());
        self::assertNull($solicitud->getAlojFini());
        self::assertNull($solicitud->getAlojFfin());
        self::assertFalse($solicitud->alojamientoCompletado());
    }

    public function testAgeHelpersUseBirthDate(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setDatosPersonales(
            'Ana',
            'Lopez',
            'M',
            (new \DateTimeImmutable('-17 years'))->format('Y-m-d'),
            'ES',
            'Estudiante',
            'Calle Mayor',
            'ES',
            '28',
            '28001',
            '+34',
            '910000000',
            '+34',
            '600000000',
            'ana@example.test',
            'B2',
            'S',
            '2',
            'web'
        );

        self::assertSame(17, $solicitud->getEdad());
        self::assertTrue($solicitud->esMenorEdad());
    }

    public function testCreateAndGroupedSettersExposeTheCompleteSolicitudState(): void
    {
        $solicitud = Solicitud::create(
            'S1', '01/07/26', '02/07/26', 'REF1', 'NIF', '12345678Z', 'Ana', 'Lopez', 'M',
            '01/01/00', 'ES', 'Estudiante', 'ES', 'Calle Mayor', '28', '28001', '34',
            '910000000', '34', '600000000', 'ana@example.test', 'B2', 'S', '2', 'web',
            'S', 'FAMILIA', '01/07/30', '15/07/30', 'N', 'N', 'TARJETA', 'S', 'S',
            'TC1', 'C1', 'ALF1', '2026', 'S', '01/08/30', '15/08/30', 'P', 'Obs', 'Motivo'
        );
        $dni = \Preinsext\Domain\Entity\Documentacion::nuevo('S1', 'D1', 'dni.pdf', 'pdf', 'dni.pdf', '/files', '/files/dni.pdf');
        $autorizacion = \Preinsext\Domain\Entity\Documentacion::nuevo('S1', 'D2', 'aut.pdf', 'pdf', 'aut.pdf', '/files', '/files/aut.pdf');
        $curso = (object) ['codnum' => 'C2'];
        $tipo = (object) ['codnum' => 'TC2'];
        $alojamiento = (object) ['nombre' => 'familia'];
        $solicitud->setCursoData('Curso CEFE', $curso, 'TC2', 'C2', '2027');
        $solicitud->setDocDni($dni);
        $solicitud->setDocAutorizacion($autorizacion);
        $solicitud->setTipoCurso('Curso CEFE');
        $solicitud->setCurso($curso);
        $solicitud->setDocumentos([$dni, $autorizacion]);
        $solicitud->setAceptoPolitica('S');
        $solicitud->setIdEstado('A');
        $solicitud->setAlojamientoData($alojamiento);

        self::assertSame('S1', $solicitud->getCodnum());
        self::assertSame('REF1', $solicitud->getReferencia());
        self::assertSame('NIF', $solicitud->getTipodoc());
        self::assertSame('12345678Z', $solicitud->getNumdoc());
        self::assertSame('Ana Lopez', $solicitud->getNombreCompletos());
        self::assertSame('M', $solicitud->getSexo());
        self::assertSame('01/01/2000', $solicitud->getDatnactoFormatted());
        self::assertSame('ES', $solicitud->getPaiNacional());
        self::assertSame('ES', $solicitud->getPaiDom());
        self::assertSame('Calle Mayor', $solicitud->getDomdom());
        self::assertSame('28', $solicitud->getPrvdom());
        self::assertSame('28001', $solicitud->getCpodom());
        self::assertSame('34', $solicitud->getPreTelefono());
        self::assertSame('910000000', $solicitud->getTelefono());
        self::assertSame('34', $solicitud->getPreMovil());
        self::assertSame('600000000', $solicitud->getMovil());
        self::assertSame('Estudiante', $solicitud->getOcupacion());
        self::assertSame('B2', $solicitud->getNivelEspanol());
        self::assertSame('S', $solicitud->getJustiEstudio());
        self::assertSame('2', $solicitud->getTiempoEstudio());
        self::assertSame('web', $solicitud->getComoConoce());
        self::assertSame('S', $solicitud->getAlojCheck());
        self::assertSame('FAMILIA', $solicitud->getAlojTipo());
        self::assertSame('N', $solicitud->getAlojFamilia());
        self::assertSame('N', $solicitud->getAlojNoCheck());
        self::assertSame('01/07/2030', $solicitud->getAlojFiniFormatted());
        self::assertSame('15/07/2030', $solicitud->getAlojFfinFormatted());
        self::assertSame('01/08/2030', $solicitud->getOtraFiniFormatted());
        self::assertSame('15/08/2030', $solicitud->getOtraFfinFormatted());
        self::assertSame('01/07/2026', $solicitud->getFaltaFormatted());
        self::assertSame('02/07/2026', $solicitud->getFmodifFormatted());
        self::assertSame('TC2', $solicitud->getTipoCodnum());
        self::assertSame('C2', $solicitud->getCursoCodnum());
        self::assertSame('ALF1', $solicitud->getCursoCodalf());
        self::assertSame('Curso CEFE', $solicitud->getTipoCurso());
        self::assertSame($curso, $solicitud->getCurso());
        self::assertSame($dni, $solicitud->getDocDni());
        self::assertSame($autorizacion, $solicitud->getDocAutorizacion());
        self::assertSame([$dni, $autorizacion], $solicitud->getDocumentos());
        self::assertSame('TARJETA', $solicitud->getMetodoPago());
        self::assertSame('S', $solicitud->getAceptoCondiciones());
        self::assertSame('S', $solicitud->getAceptoPolitica());
        self::assertSame('S', $solicitud->getConsientoImagen());
        self::assertSame('A', $solicitud->getIdEstado());
        self::assertSame('Obs', $solicitud->getObservaciones());
        self::assertSame('Motivo', $solicitud->getMotivosDenegacion());
        self::assertSame($alojamiento, $solicitud->getAlojamiento());
        self::assertSame('2027', $solicitud->getAnyAnyaca());
        self::assertSame('en', $solicitud->getIdiomaFormulario());
    }

    private function completeSolicitud(): Solicitud
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setTipoCodnum('1');
        $solicitud->setCursoCodnum('10');
        $solicitud->setAlojamiento('S', 'FAMILIA', '2030-07-01', '2030-07-15', 'S', null);
        $solicitud->setDatosPersonales(
            'Ana',
            'Lopez',
            'M',
            '2000-01-01',
            'ES',
            'Estudiante',
            'Calle Mayor',
            'ES',
            '28',
            '28001',
            '+34',
            '910000000',
            '+34',
            '600000000',
            'ana@example.test',
            'B2',
            'S',
            '2',
            'web'
        );
        $solicitud->setMetodoPago('TARJETA');

        return $solicitud;
    }
}
