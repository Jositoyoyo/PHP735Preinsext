<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\Create;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTasaCommandValidationTest extends TestCase
{
    /** @var ValidatorInterface */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = ValidatorFactory::create();
    }

    public function testRequestNormalizesAndValidatesFields(): void
    {
        $valid = CreateTasaCommand::fromArray([
            'curso_codigo' => ' A001 ', 'anyo_academico' => ' 2026-27 ', 'descripcion' => ' Matrícula ',
            'descripcionIngles' => ' Tuition fee ', 'importe' => ' 125,50 ', 'aceCodigo' => '7',
            'conceptoPresupuesto' => 'MATRICULA', 'ambitoPresupuesto' => 'GENERAL',
            'tipo_tasa_codigo' => ' 550 ', 'tipo_importe_codigo' => ' D ', 'tipoCursoCodigo' => 'CURSO',
            'alojamientoTipo' => 'RESIDENCIA', 'numSemanas' => '2',
        ]);
        $valid->normalize();
        self::assertSame([], $this->messagesFor($valid));
        self::assertSame('A001', $valid->cursoCodigo);
        self::assertSame('Matrícula', $valid->descripcion);
        self::assertSame('Tuition fee', $valid->descripcionIngles);
        self::assertSame('125,50', $valid->importe);
        self::assertFalse(property_exists($valid, 'aceCodigo'));
        self::assertFalse(property_exists($valid, 'tipoTasaCodigo'));
        self::assertFalse(property_exists($valid, 'tipoImporteCodigo'));
        self::assertFalse(property_exists($valid, 'tipoCursoCodigo'));
        self::assertFalse(property_exists($valid, 'alojamientoTipo'));
        self::assertFalse(property_exists($valid, 'numSemanas'));

        $invalid = CreateTasaCommand::fromArray([
            'curso_codigo' => 'ABCDE', 'anyo_academico' => '2026', 'descripcion' => '',
            'descripcionIngles' => str_repeat('x', 76), 'importe' => '-1',
        ]);
        $invalid->normalize();
        $messages = $this->messagesFor($invalid);
        self::assertContains('backoffice.tasas.messages.curso_codigo_invalid', $messages);
        self::assertContains('backoffice.tasas.messages.anyo_academico_invalid', $messages);
        self::assertContains('backoffice.tasas.messages.descripcion_invalid', $messages);
        self::assertContains('backoffice.tasas.messages.descripcion_ingles_invalid', $messages);
        self::assertContains('backoffice.tasas.messages.importe_invalid', $messages);
    }

    /** @dataProvider commandClasses */
    public function testRequiredFieldsAndCurrencyFormat(string $class): void
    {
        $data = ['cursoCodigo' => 'A001', 'anyoAcademico' => '2026-27', 'descripcion' => 'Tasa', 'descripcionIngles' => 'Fee', 'importe' => '1,20', 'conceptoPresupuesto' => 'OTRO', 'ambitoPresupuesto' => 'GENERAL'];
        $valid = $class::fromArray($data);
        $valid->normalize();
        self::assertSame([], $this->messagesFor($valid));
        foreach (['0', '0,00', '0.00'] as $value) {
            $zero = $class::fromArray(array_merge($data, ['importe' => $value]));
            $zero->normalize();
            self::assertSame([], $this->messagesFor($zero));
        }
        foreach (['-1', 'abc', '1.234'] as $value) {
            $invalid = $class::fromArray(array_merge($data, ['importe' => $value]));
            $invalid->normalize();
            self::assertContains('backoffice.tasas.messages.importe_invalid', $this->messagesFor($invalid));
        }
        $missing = $class::fromArray(array_merge($data, ['descripcionIngles' => '', 'conceptoPresupuesto' => '', 'ambitoPresupuesto' => '']));
        $missing->normalize();
        $messages = $this->messagesFor($missing);
        self::assertContains('backoffice.tasas.messages.descripcion_ingles_invalid', $messages);
        self::assertContains('backoffice.tasas.messages.import_concept_required', $messages);
        self::assertContains('backoffice.tasas.messages.import_scope_required', $messages);
    }

    public function commandClasses(): array
    {
        return [[CreateTasaCommand::class], [UpdateTasaCommand::class]];
    }

    private function messagesFor($request): array
    {
        $messages = [];
        foreach ($this->validator->validate($request) as $violation) {
            /** @var ConstraintViolationInterface $violation */
            $messages[] = $violation->getMessage();
        }

        return $messages;
    }
}
