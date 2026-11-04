<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Create;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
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
        $valid = CreateTipoCursoCommand::fromArray(['codalf' => ' CUCE ', 'nomes' => ' Curso ', 'activo' => '1']);
        $valid->normalize();
        self::assertSame([], $this->messagesFor($valid));
        self::assertSame('CUCE', $valid->codalf);
        self::assertSame('Curso', $valid->nomes);
        self::assertTrue($valid->activo);

        $invalid = CreateTipoCursoCommand::fromArray([]);
        $invalid->normalize();
        self::assertContains('backoffice.tipos_curso.messages.codalf_required', $this->messagesFor($invalid));
        self::assertContains('backoffice.tipos_curso.messages.nomes_required', $this->messagesFor($invalid));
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
