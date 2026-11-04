<?php

namespace Tests\Preinsext\Unit\Presentation\Form;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Form\Solicitud\SolicitudResumenFormFactory;
use Symfony\Component\Form\Forms;

class SolicitudResumenFormFactoryTest extends TestCase
{
    public function testContainsOnlyConsentFields(): void
    {
        $form = $this->createForm($this->solicitud());

        self::assertSame(
            ['acepto_condiciones', 'consiento_imagen'],
            array_keys($form->all())
        );
        self::assertTrue($form->get('acepto_condiciones')->getConfig()->getRequired());
        self::assertFalse($form->get('consiento_imagen')->getConfig()->getRequired());
    }

    public function testTransformsSubmittedCheckboxesToSNValues(): void
    {
        $solicitud = $this->solicitud();
        $form = $this->createForm($solicitud);

        $form->submit([
            'acepto_condiciones' => '1',
            'consiento_imagen' => '1',
        ]);

        self::assertSame('S', $solicitud->getAceptoCondiciones());
        self::assertSame('S', $solicitud->getConsientoImagen());
    }

    public function testTransformsMissingOptionalConsentToN(): void
    {
        $solicitud = $this->solicitud();
        $form = $this->createForm($solicitud);

        $form->submit(['acepto_condiciones' => '1']);

        self::assertSame('S', $solicitud->getAceptoCondiciones());
        self::assertSame('N', $solicitud->getConsientoImagen());
    }

    private function createForm(Solicitud $solicitud)
    {
        $formFactory = Forms::createFormFactoryBuilder()
            ->addType(new SolicitudResumenFormFactory())
            ->getFormFactory();

        return $formFactory->create(SolicitudResumenFormFactory::class, $solicitud);
    }

    private function solicitud(): Solicitud
    {
        return Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
    }
}
