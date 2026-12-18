<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Create;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoCommand;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreatePeriodoCommandValidationTest extends TestCase
{
    /** @var ValidatorInterface */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = ValidatorFactory::create();
    }

    public function testRequestValidatesDateFormatAndRange(): void
    {
        $valid = CreatePeriodoCommand::fromArray([
            'descripcion' => ' Periodo ', 'anyo_academico' => '2026-27',
            'fecha_desde' => '2026-01-01', 'fecha_hasta' => '2026-12-31',
        ]);
        $valid->normalize();
        self::assertSame([], $this->messagesFor($valid));
        self::assertSame('Periodo', $valid->descripcion);

        $invalidDate = CreatePeriodoCommand::fromArray([
            'descripcion' => 'Periodo', 'anyo_academico' => '2026-27',
            'fecha_desde' => '01/01/2026', 'fecha_hasta' => '2026-12-31',
        ]);
        $invalidDate->normalize();
        self::assertContains('backoffice.periodos.messages.fecha_invalid', $this->messagesFor($invalidDate));

        $invalidRange = CreatePeriodoCommand::fromArray([
            'descripcion' => 'Periodo', 'anyo_academico' => '2026-27',
            'fecha_desde' => '2026-12-31', 'fecha_hasta' => '2026-01-01',
        ]);
        $invalidRange->normalize();
        self::assertContains('backoffice.periodos.messages.date_range_invalid', $this->messagesFor($invalidRange));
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
