<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Tasa\Create;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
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
