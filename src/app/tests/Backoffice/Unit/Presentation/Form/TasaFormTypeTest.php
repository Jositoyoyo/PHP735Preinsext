<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Application\Abstractions\Persistence\Tasa\TasaFormChoicesRepositoryInterface;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Presentation\Form\Tasa\TasaFormFactory;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Validator\Validation;

class TasaFormTypeTest extends TestCase
{
    public function testListsUniqueChoicesAndRequiresFields(): void
    {
        $type = $this->formType();
        $type->createForm(new CreateTasaCommand(), ['data_class' => CreateTasaCommand::class, 'csrf_protection' => false]);
        $form = $type->getForm();
        $view = $form->createView();
        self::assertSame(['6662', '6663'], array_map(static function ($choice) { return $choice->value; }, $view['cursoCodigo']->vars['choices']));
        self::assertSame('6662 — Curso de español', $view['cursoCodigo']->vars['choices'][0]->label);
        self::assertSame(['2026-27', '2025-26'], array_map(static function ($choice) { return $choice->value; }, $view['anyoAcademico']->vars['choices']));
        foreach (['cursoCodigo', 'descripcion', 'descripcionIngles', 'importe', 'conceptoPresupuesto'] as $field) {
            self::assertTrue($form->get($field)->isRequired());
        }
        self::assertTrue($form->get('anyoAcademico')->isDisabled());
        self::assertFalse($form->has('ambitoPresupuesto'));
    }

    public function testEditKeepsHistoricalValuesAndPreservesAmountAsText(): void
    {
        $command = new UpdateTasaCommand('9999', '2020-21', 'Tasa', '48.00', 'Fee', 'OTRO', 'GENERAL');
        $type = $this->formType();
        $type->createForm($command, ['data_class' => UpdateTasaCommand::class, 'csrf_protection' => false, 'preserve_existing' => true]);
        $form = $type->getForm();
        $view = $form->createView();
        self::assertSame('9999', $view['cursoCodigo']->vars['value']);
        self::assertSame('2020-21', $view['anyoAcademico']->vars['value']);
        $form->submit(['cursoCodigo' => '9999', 'anyoAcademico' => '2099-00', 'descripcion' => 'Tasa', 'descripcionIngles' => 'Fee', 'importe' => '125,50', 'conceptoPresupuesto' => 'OTRO']);
        self::assertTrue($form->isValid());
        self::assertSame('2020-21', $command->anyoAcademico);
        self::assertSame('125,50', $command->importe);
        self::assertCount(0, ValidatorFactory::create()->validate($command));
    }

    /** @dataProvider invalidSelections */
    public function testRejectsManipulatedChoices(array $extra): void
    {
        $type = $this->formType();
        $type->createForm(new CreateTasaCommand(), ['data_class' => CreateTasaCommand::class, 'csrf_protection' => false]);
        $form = $type->getForm();
        $form->submit(array_merge(['cursoCodigo' => '6662', 'anyoAcademico' => '2026-27', 'descripcion' => 'Tasa', 'descripcionIngles' => 'Fee', 'importe' => '48.00', 'conceptoPresupuesto' => 'OTRO', 'ambitoPresupuesto' => 'GENERAL'], $extra));
        self::assertFalse($form->isValid());
    }

    public function invalidSelections(): array
    {
        return ['curso' => [['cursoCodigo' => '9999']], 'ambito' => [['ambitoPresupuesto' => 'CEFE']]];
    }

    private function formType(): TasaFormType
    {
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new TasaFormFactory())->getFormFactory();
        $repository = $this->createMock(TasaFormChoicesRepositoryInterface::class);
        $repository->method('findCourseCodes')->willReturn(['6662 — Curso de español' => '6662', '6663' => '6663']);
        $repository->method('findAcademicYears')->willReturn(['2026-27', '2025-26', '2026-27']);
        return new TasaFormType($factory, $repository);
    }
}
