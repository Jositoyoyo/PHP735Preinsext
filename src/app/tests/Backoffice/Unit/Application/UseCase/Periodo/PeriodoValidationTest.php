<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\PeriodoValidation;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;

class PeriodoValidationTest extends TestCase
{
    /** @dataProvider commandClasses */
    public function testAllRequiredFieldsAreReportedSeparately(string $class): void
    {
        $command = $class::fromArray([]);
        $command->normalize();
        $result = PeriodoValidation::invalid(ValidatorFactory::create()->validate($command));
        self::assertSame([
            'descripcion' => 'backoffice.periodos.messages.descripcion_required',
            'anyo_academico' => 'backoffice.periodos.messages.anyo_required',
            'fecha_desde' => 'backoffice.periodos.messages.fecha_required',
            'fecha_hasta' => 'backoffice.periodos.messages.fecha_required',
        ], $result->getMeta()['errors']);
    }

    /** @dataProvider commandClasses */
    public function testFormatAndDateErrorsPointToCorrectFields(string $class): void
    {
        $command = $class::fromArray([
            'descripcion' => 'Periodo', 'anyo_academico' => '2026',
            'fecha_desde' => '2026-02-30', 'fecha_hasta' => '2026-13-01',
        ]);
        $command->normalize();
        $result = PeriodoValidation::invalid(ValidatorFactory::create()->validate($command));
        $errors = $result->getMeta()['errors'];
        self::assertCount(3, $errors);
        self::assertSame('backoffice.periodos.messages.anyo_invalid', $errors['anyo_academico']);
        self::assertSame('backoffice.periodos.messages.fecha_invalid', $errors['fecha_desde']);
        self::assertSame('backoffice.periodos.messages.fecha_invalid', $errors['fecha_hasta']);
    }

    /** @dataProvider commandClasses */
    public function testValidFormatAndRangeRules(string $class): void
    {
        $validator = ValidatorFactory::create();
        $command = $class::fromArray([
            'descripcion' => 'Periodo', 'anyo_academico' => ' 2026-27 ',
            'fecha_desde' => '2026-01-01', 'fecha_hasta' => '2026-12-31',
        ]);
        $command->normalize();
        self::assertCount(0, $validator->validate($command));
        $command->fechaDesde = '2026-12-31';
        $command->fechaHasta = '2026-01-01';
        $result = PeriodoValidation::invalid($validator->validate($command));
        self::assertSame(['fecha_desde' => 'backoffice.periodos.messages.date_range_invalid'], $result->getMeta()['errors']);
    }

    public function commandClasses(): array
    {
        return [[CreatePeriodoCommand::class], [UpdatePeriodoCommand::class]];
    }
}
