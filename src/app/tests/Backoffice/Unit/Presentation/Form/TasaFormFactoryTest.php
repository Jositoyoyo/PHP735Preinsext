<?php

namespace Tests\Backoffice\Unit\Presentation\Form;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Presentation\Form\Tasa\TasaFormFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\Security\Csrf\CsrfTokenManager;

class TasaFormFactoryTest extends TestCase
{
    public function testMapsFinalFieldsToCreateCommand(): void
    {
        $command = new CreateTasaCommand('A001', '2026-27', 'Matrícula', '100.00');
        $form = $this->formFactory()->create(TasaFormFactory::class, $command, [
            'csrf_protection' => false,
            'data_class' => CreateTasaCommand::class,
            'course_codes' => ['A001' => 'A001', 'B002' => 'B002'],
            'academic_years' => ['2026-27' => '2026-27', '2027-28' => '2027-28'],
        ]);

        self::assertSame([
            'cursoCodigo',
            'anyoAcademico',
            'descripcion',
            'descripcionIngles',
            'importe',
            'conceptoPresupuesto',
            'ambitoPresupuesto',
        ], array_keys($form->all()));

        $form->submit([
            'cursoCodigo' => 'B002',
            'anyoAcademico' => '2027-28',
            'descripcion' => 'Curso intensivo',
            'descripcionIngles' => 'Intensive course',
            'importe' => '125,50',
            'conceptoPresupuesto' => 'MATRICULA',
            'ambitoPresupuesto' => 'CEFE',
        ]);

        self::assertSame('B002', $command->cursoCodigo);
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
            'descripcionIngles' => '',
            'importe' => '150.00',
            'conceptoPresupuesto' => '',
            'ambitoPresupuesto' => '',
        ]);

        self::assertSame('Curso actualizado', $command->descripcion);
        self::assertNull($command->descripcionIngles);
        self::assertSame('150.00', $command->importe);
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
            ->addType(new TasaFormFactory())
            ->getFormFactory();
    }
}
