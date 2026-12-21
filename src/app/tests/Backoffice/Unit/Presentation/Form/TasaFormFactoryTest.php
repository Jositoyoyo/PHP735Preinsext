<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Presentation\Form\Tasa\TasaFormFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Validator\Validation;

class TasaFormFactoryTest extends TestCase
{
    public function testMapsFinalFieldsToCreateCommand(): void
    {
        $command = new CreateTasaCommand('MNA', '2026-27', 'Matrícula', '100.00');
        $command->ambitoPresupuesto = 'GENERAL';
        $form = $this->formFactory()->create(TasaFormFactory::class, $command, [
            'csrf_protection' => false,
            'data_class' => CreateTasaCommand::class,
            'course_codes' => ['A001' => 'A001', 'B002' => 'B002'],
            'academic_years' => ['2026-27' => '2026-27', '2027-28' => '2027-28'],
        ]);

        self::assertSame([
            'anyoAcademico',
            'conceptoPresupuesto',
            'descripcion',
            'descripcionIngles',
            'importe',
        ], array_keys($form->all()));

        $form->submit([
            'anyoAcademico' => '2027-28',
            'descripcion' => 'Curso intensivo',
            'descripcionIngles' => 'Intensive course',
            'importe' => '125,50',
            'conceptoPresupuesto' => 'MATRICULA',
        ]);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertTrue($form->get('anyoAcademico')->isDisabled());
        self::assertSame('2026-27', $command->anyoAcademico);
        self::assertSame('MNA', $command->cursoCodigo);
        self::assertSame('GENERAL', $command->ambitoPresupuesto);
        self::assertSame('Intensive course', $command->descripcionIngles);
        self::assertSame('MATRICULA', $command->conceptoPresupuesto);
    }

    public function testMapsFinalFieldsToUpdateCommand(): void
    {
        $command = new UpdateTasaCommand('A001', '2026-27', 'Matrícula', '100.00');
        $form = $this->formFactory()->create(TasaFormFactory::class, $command, [
            'csrf_protection' => false,
            'data_class' => UpdateTasaCommand::class,
            'course_codes' => ['A001' => 'A001', 'B002' => 'B002'],
            'academic_years' => ['2026-27' => '2026-27', '2027-28' => '2027-28'],
        ]);

        $form->submit([
            'cursoCodigo' => 'B002',
            'anyoAcademico' => '2027-28',
            'descripcion' => 'Curso actualizado',
            'descripcionIngles' => 'Updated course',
            'importe' => '150.00',
            'conceptoPresupuesto' => 'MATRICULA',
        ]);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('B002', $command->cursoCodigo);
        self::assertSame('2026-27', $command->anyoAcademico);
        self::assertSame('Curso actualizado', $command->descripcion);
        self::assertSame('Updated course', $command->descripcionIngles);
        self::assertSame('150.00', $command->importe);
    }

    public function testRequiredFieldsAreValidated(): void
    {
        $command = new CreateTasaCommand('MNA', '2026-27');
        $form = $this->formFactory()->create(TasaFormFactory::class, $command, [
            'csrf_protection' => false,
            'data_class' => CreateTasaCommand::class,
            'academic_years' => ['2026-27' => '2026-27'],
        ]);
        $form->submit(['descripcion' => '', 'descripcionIngles' => '', 'importe' => '', 'conceptoPresupuesto' => '']);
        self::assertFalse($form->isValid());
        foreach (['descripcion', 'descripcionIngles', 'importe', 'conceptoPresupuesto'] as $field) {
            self::assertGreaterThan(0, count($form->get($field)->getErrors()), $field);
        }
    }

    /** @dataProvider amountValues */
    public function testAmountAllowsZeroAndRejectsNegativeValues(string $class, string $amount, bool $valid): void
    {
        $command = $class === CreateTasaCommand::class
            ? new CreateTasaCommand('MNA', '2026-27', 'Tasa', '0')
            : new UpdateTasaCommand('A001', '2026-27', 'Tasa', '0');
        $form = $this->formFactory()->create(TasaFormFactory::class, $command, [
            'csrf_protection' => false,
            'data_class' => $class,
            'academic_years' => ['2026-27' => '2026-27'],
            'course_codes' => ['A001' => 'A001'],
        ]);
        $data = ['descripcion' => 'Tasa', 'descripcionIngles' => 'Fee', 'importe' => $amount, 'conceptoPresupuesto' => 'OTRO'];
        if ($class === UpdateTasaCommand::class) {
            $data['cursoCodigo'] = 'A001';
        }
        $form->submit($data);
        self::assertSame($valid, $form->isValid(), (string) $form->getErrors(true));
        if (!$valid) {
            self::assertGreaterThan(0, count($form->get('importe')->getErrors()));
        }
    }

    public function amountValues(): array
    {
        return [
            [CreateTasaCommand::class, '0', true], [CreateTasaCommand::class, '0,00', true],
            [CreateTasaCommand::class, '-8', false], [UpdateTasaCommand::class, '0', true],
            [UpdateTasaCommand::class, '0.00', true], [UpdateTasaCommand::class, '-0,01', false],
        ];
    }

    public function testRejectsUnsupportedDataClass(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->formFactory()->create(TasaFormFactory::class, new \stdClass(), [
            'csrf_protection' => false,
            'data_class' => \stdClass::class,
        ]);
    }

    private function formFactory()
    {
        return Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new TasaFormFactory())
            ->getFormFactory();
    }
}
