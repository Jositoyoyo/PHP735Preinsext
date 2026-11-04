<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\Create;

use Backoffice\Application\UseCase\Curso\Create\CreateCursoCommand;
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
