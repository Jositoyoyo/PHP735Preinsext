<?php

namespace Tests\Backoffice\Unit\Application\Service\Recibo;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\Service\Recibo\CartaConfirmacionMatriculaViewDataFactory;
use PHPUnit\Framework\TestCase;

class CartaConfirmacionMatriculaViewDataFactoryTest extends TestCase
{
    public function testBuildsSpanishLetterWithAddressGenderAndAccommodation(): void
    {
        $data = (new CartaConfirmacionMatriculaViewDataFactory())->create(
            $this->solicitud()
        );

        self::assertSame('19', $data->getSolicitudId());
        self::assertSame('es', $data->get('locale'));
        self::assertSame('feminine', $data->get('salutation'));
        self::assertSame('Curso de Lengua y Cultura Española', $data->get('courseName'));
        self::assertSame(
            ['18 rue du onze novembre', '42000 - Saint-Etienne', 'Francia'],
            $data->get('addressLines')
        );
        self::assertTrue($data->get('hasAccommodation'));
        self::assertSame('Habitación individual', $data->get('accommodationType'));
    }

    public function testUsesEnglishAlternativeDatesAndOmitsAccommodation(): void
    {
        $solicitud = $this->solicitud([
            'getIdiomaFormulario' => 'en',
            'getOtraFecha' => 'S',
            'getOtraFechaInicio' => new \DateTimeImmutable('2026-08-10'),
            'getOtraFechaFin' => new \DateTimeImmutable('2026-08-21'),
            'getAlojCheck' => null,
        ]);

        $data = (new CartaConfirmacionMatriculaViewDataFactory())->create(
            $solicitud
        );

        self::assertSame('en', $data->get('locale'));
        self::assertSame('Spanish Language and Culture Course', $data->get('courseName'));
        self::assertSame('2026-08-10', $data->get('courseStart')->format('Y-m-d'));
        self::assertSame('2026-08-21', $data->get('courseEnd')->format('Y-m-d'));
        self::assertFalse($data->get('hasAccommodation'));
    }

    private function solicitud(array $overrides = []): SolicitudDetailReadModel
    {
        $solicitud = $this->createMock(SolicitudDetailReadModel::class);
        $values = array_merge([
            'getCodnum' => '19',
            'getNombre' => 'Selma',
            'getApellidos' => 'Guerrouj',
            'getIdiomaFormulario' => 'es',
            'getSexoNombreEs' => 'Mujer',
            'getSexoNombreEn' => 'Woman',
            'getDomicilio' => '18 rue du onze novembre',
            'getCodigoPostal' => '42000',
            'getProvinciaTexto' => 'Saint-Etienne',
            'getPaisDomicilioNombreEs' => 'Francia',
            'getPaisDomicilioNombreEn' => 'France',
            'getCursoCodalf' => 'C1',
            'getCursoNombreEs' => 'Curso de Lengua y Cultura Española',
            'getCursoNombreEn' => 'Spanish Language and Culture Course',
            'getCursoFechaInicio' => new \DateTimeImmutable('2026-07-27'),
            'getCursoFechaFin' => new \DateTimeImmutable('2026-08-07'),
            'getAlojCheck' => 'S',
            'getAlojNoCheck' => null,
            'getAlojTipoNombreEs' => 'Habitación individual',
            'getAlojTipoNombreEn' => 'Single room',
            'getAlojFechaInicio' => new \DateTimeImmutable('2026-07-26'),
            'getAlojFechaFin' => new \DateTimeImmutable('2026-08-08'),
        ], $overrides);
        foreach ($values as $method => $value) {
            $solicitud->method($method)->willReturn($value);
        }
        return $solicitud;
    }
}
