<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Presentation\Form\Panel\PanelFormFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

class PanelFormFactoryTest extends TestCase
{
    public function testPeriodHasNullDefaultValue(): void
    {
        $form = $this->formFactory()->create(PanelFormFactory::class, null, [
            'periodos' => ['2026' => 2],
        ]);

        self::assertNull($form->get('periodo_codnum')->getData());
    }

    public function testPeriodCanHaveSelectedDefaultValue(): void
    {
        $form = $this->formFactory()->create(PanelFormFactory::class, [
            'periodo_codnum' => 2,
        ], [
            'periodos' => ['2025' => 1, '2026' => 2],
        ]);

        self::assertSame(2, $form->get('periodo_codnum')->getData());
    }

    public function testValidPeriodCanBeSubmitted(): void
    {
        $form = $this->formFactory()->create(PanelFormFactory::class, null, [
            'periodos' => ['2025' => 1, '2026' => 2],
        ]);

        $form->submit(['periodo_codnum' => '2']);

        self::assertTrue($form->isSubmitted());
        self::assertTrue($form->isValid());
        self::assertSame(2, $form->get('periodo_codnum')->getData());
    }

    public function testNullPeriodIsRejected(): void
    {
        $form = $this->formFactory()->create(PanelFormFactory::class, null, [
            'periodos' => ['2026' => 2],
        ]);

        $form->submit(['periodo_codnum' => '']);

        self::assertFalse($form->isValid());
    }

    private function formFactory()
    {
        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new PanelFormFactory())
            ->getFormFactory();
    }
}
