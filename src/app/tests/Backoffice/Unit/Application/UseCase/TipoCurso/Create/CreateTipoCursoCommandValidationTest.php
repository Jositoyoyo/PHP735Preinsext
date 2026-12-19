<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Create;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTipoCursoCommandValidationTest extends TestCase
{
    /** @var ValidatorInterface */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = ValidatorFactory::create();
    }

    public function testRequestNormalizesAndValidatesRequiredFields(): void
    {
        $valid = CreateTipoCursoCommand::fromArray(['codalf' => ' CUCE ', 'nomes' => ' Curso ', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '51', 'activo' => '1']);
        $valid->normalize();
        self::assertSame([], $this->messagesFor($valid));
        self::assertSame('Curso', $valid->nomes);
        self::assertTrue($valid->activo);

        $invalid = CreateTipoCursoCommand::fromArray([]);
        $invalid->normalize();
        self::assertContains('backoffice.tipos_curso.messages.nomes_required', $this->messagesFor($invalid));
        self::assertContains('backoffice.tipos_curso.messages.nomen_required', $this->messagesFor($invalid));
        self::assertContains('backoffice.tipos_curso.messages.desces_required', $this->messagesFor($invalid));
        self::assertContains('backoffice.tipos_curso.messages.descen_required', $this->messagesFor($invalid));
        self::assertContains('backoffice.tipos_curso.messages.tipo_required', $this->messagesFor($invalid));
    }

    /** @dataProvider commandClasses */
    public function testByteLimitsMatchOracleColumns(string $commandClass): void
    {
        $command = $commandClass::fromArray([
            'nomes' => str_repeat('á', 50), 'nomen' => str_repeat('x', 100),
            'desces' => str_repeat('á', 100), 'descen' => str_repeat('x', 200), 'tipo_codalf' => '51',
        ]);
        $command->normalize();
        self::assertSame([], $this->messagesFor($command));

        $command->nomes .= 'x';
        $command->nomen .= 'x';
        $command->desces .= 'x';
        $command->descen .= 'x';
        $messages = $this->messagesFor($command);
        foreach (['nomes', 'nomen', 'desces', 'descen'] as $field) {
            self::assertContains('backoffice.tipos_curso.messages.' . $field . '_too_long', $messages);
        }
    }

    public function commandClasses(): array
    {
        return [[CreateTipoCursoCommand::class], [UpdateTipoCursoCommand::class]];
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
