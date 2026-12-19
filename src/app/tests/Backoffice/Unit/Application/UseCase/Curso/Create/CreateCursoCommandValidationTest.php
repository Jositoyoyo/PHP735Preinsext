<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\Create;

use Backoffice\Application\UseCase\Curso\Create\CreateCursoCommand;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoCommand;
use Backoffice\Application\UseCase\Curso\CursoValidation;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateCursoCommandValidationTest extends TestCase
{
    /** @var ValidatorInterface */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = ValidatorFactory::create();
    }

    public function testRequestNormalizesAndValidatesRequiredFields(): void
    {
        $valid = CreateCursoCommand::fromArray([
            'codalf' => ' ESP ', 'any_anyaca' => ' 2026 ', 'desces' => ' Descripcion ES ',
            'descen' => ' Description EN ', 'num_semanas' => ' 4 ',
            'nomes' => 'Nombre', 'nomen' => 'Name', 'centro' => '2', 'tipo_codalf' => '48',
            'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50',
            'mes' => '6', 'anio' => '2026',
        ]);
        $valid->normalize();

        self::assertSame([], $this->messagesFor($valid));
        self::assertSame('ESP', $valid->codalf);
        self::assertSame('2026', $valid->anyAnyaca);
        self::assertSame('Descripcion ES', $valid->desces);
        self::assertSame('Description EN', $valid->descen);
        self::assertSame('4', $valid->numSemanas);

        $invalid = CreateCursoCommand::fromArray([]);
        $invalid->normalize();
        self::assertContains('backoffice.cursos.messages.codalf_required', $this->messagesFor($invalid));
        self::assertContains('backoffice.cursos.messages.anyo_required', $this->messagesFor($invalid));
        self::assertCount(12, $this->messagesFor($invalid));

        $update = UpdateCursoCommand::fromArray([]);
        $update->normalize();
        $violations = $this->validator->validate($update);
        self::assertCount(12, $violations);
        $errors = CursoValidation::invalid($violations)->getMeta()['errors'];
        self::assertCount(12, $errors);
        self::assertArrayHasKey('any_anyaca', $errors);
        self::assertArrayHasKey('tipo_codalf', $errors);
        self::assertArrayHasKey('fecha_inicio', $errors);
        self::assertArrayHasKey('num_semanas', $errors);
    }

    public function testDescriptionsAreOptionalForCreateAndUpdate(): void
    {
        $data = ['codalf' => 'ESP', 'nomes' => 'Nombre', 'nomen' => 'Name', 'centro' => '2',
            'any_anyaca' => '2026-27', 'tipo_codalf' => '48', 'fecha_inicio' => '15/06/26',
            'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '4', 'mes' => '6', 'anio' => '2026'];
        foreach ([CreateCursoCommand::fromArray($data), UpdateCursoCommand::fromArray($data)] as $command) {
            self::assertSame([], $this->messagesFor($command));
            self::assertNull($command->desces);
            self::assertNull($command->descen);
        }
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
