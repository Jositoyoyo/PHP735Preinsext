<?php

namespace Tests\Preinsext\Unit\Presentation\Session;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Persona;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Session\PreinsextSessionService;
use Preinsext\Presentation\Session\SessionData;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class PreinsextSessionServiceTest extends TestCase
{
    /** @var Session */
    private $session;

    private function service(): PreinsextSessionService
    {
        $this->session = new Session(new MockArraySessionStorage());
        return new PreinsextSessionService($this->session);
    }

    public function testSessionDataIsCreatedAndPersistedWhenMissing(): void
    {
        $service = $this->service();

        $data = $service->getSessionData();

        self::assertInstanceOf(SessionData::class, $data);
        self::assertSame($data, $service->getSessionData());
        self::assertFalse($service->isAcceso());
        self::assertFalse($service->isIndentificacion());
        self::assertFalse($service->getReferenciaRecordar());
        self::assertNull($service->getSolCodnum());
        self::assertNull($service->getNombre());
        self::assertNull($service->getApellidos());
        self::assertNull($service->getEmail());
        self::assertNull($service->getReferencia());
        self::assertNull($service->getTipodoc());
        self::assertNull($service->getNumdoc());
        self::assertNull($service->getAnyanyaca());
        self::assertSame('en', $service->getIdioma());
    }

    public function testLoginPopulatesIdentityAndMarksIdentificationWhenReferenceIsMissing(): void
    {
        $service = $this->service();
        $persona = Persona::create(
            'NIF', '12345678Z', 'Ana', 'Lopez', 'Garcia', 'M', '2000-01-01',
            'ES', 'ES', 'Calle Mayor', '1', '28001', 'Madrid', 'ana@example.test',
            '910000000', '600000000'
        );

        $service->iniciarSesion($persona, '2026');

        self::assertTrue($service->isAcceso());
        self::assertTrue($service->isIndentificacion());
        self::assertSame('NIF', $service->getTipodoc());
        self::assertSame('12345678Z', $service->getNumdoc());
        self::assertSame('Ana', $service->getNombre());
        self::assertSame('Lopez Garcia', $service->getApellidos());
        self::assertSame('ana@example.test', $service->getEmail());
        self::assertSame('2026', $service->getAnyanyaca());
        self::assertSame('910000000', $service->getSessionData()->getTelefono());
        self::assertSame('600000000', $service->getSessionData()->getMovil());
    }

    public function testLoginWithExistingReferenceKeepsIdentificationFlagClear(): void
    {
        $service = $this->service();
        $persona = Persona::createFromSolicitud(
            'NIF', '12345678Z', 'Ana', 'Lopez', '2000-01-01', 'ES', 'ES',
            'Calle Mayor', 'ana@example.test', '910000000', '600000000', 'REF1'
        );

        $service->iniciarSesion($persona, '2026');

        self::assertTrue($service->isAcceso());
        self::assertFalse($service->isIndentificacion());
        self::assertSame('REF1', $service->getReferencia());
    }

    public function testLoginWithoutAcademicYear(): void
    {
        $service = $this->service();
        $service->iniciarSesion(Persona::nueva('NIF', '12345678Z'), null);

        self::assertTrue($service->isAcceso());
        self::assertTrue($service->isIndentificacion());
        self::assertNull($service->getAnyanyaca());
    }

    public function testSettersRefreshAndLocaleUpdateStoredSessionData(): void
    {
        $service = $this->service();
        $service->setAcceso(true);
        $service->setIndentificacion(true);
        $service->setSolCodnum('SOL9');
        $service->setReferenciaRecordar(true);
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF1');
        $solicitud->setDatosPersonales(
            'Eva', 'Santos', 'M', '1999-01-01', 'ES', 'Estudiante', 'Calle 1', 'ES',
            '28', '28001', '+34', '910000000', '+34', '600000000', 'eva@example.test',
            'B2', 'S', '2', 'web'
        );
        $service->refreshFromSolicitud($solicitud);

        self::assertTrue($service->isAcceso());
        self::assertTrue($service->isIndentificacion());
        self::assertSame('SOL9', $service->getSolCodnum());
        self::assertTrue($service->getReferenciaRecordar());
        self::assertSame('Eva', $service->getNombre());
        self::assertSame('Santos', $service->getApellidos());
        self::assertSame('eva@example.test', $service->getEmail());
        self::assertSame('en', $service->getIdioma());
        $this->session->set('_locale', 'es');

        $service->cerrarSesion();
        self::assertFalse($service->isAcceso());
        self::assertNull($service->getSolCodnum());
        self::assertSame('es', $service->getIdioma());
    }
}
