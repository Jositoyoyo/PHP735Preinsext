<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Create;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Create\TipoCursoCodeGenerator;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTipoCursoUseCaseTest extends TestCase
{
    public function testCreateRejectsMissingRequiredFields(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::never())->method('insert');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList([
            new ConstraintViolation('backoffice.tipos_curso.messages.codalf_required', null, [], null, 'codalf', null),
        ]));

        $result = (new CreateTipoCursoUseCase($repository, $validator, new TipoCursoCodeGenerator()))->execute(
            CreateTipoCursoCommand::fromArray(['nomes' => 'Curso'])
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.tipos_curso.messages.codalf_required', $result->getMessage());
    }

    public function testCreateTrimsDataAndPersistsTipoCurso(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::once())->method('insert')->with(self::callback(function (TipoCurso $tipoCurso): bool {
            return preg_match('/^[A-Z0-9]{10}$/D', $tipoCurso->getCodalf()) === 1 && $tipoCurso->getNomes() === 'Curso' && $tipoCurso->isActivo();
        }));
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new CreateTipoCursoUseCase($repository, $validator, new TipoCursoCodeGenerator()))->execute(CreateTipoCursoCommand::fromArray([
            'codalf' => ' CUCE ', 'nomes' => ' Curso ', 'activo' => '1', 'tipo_codalf' => '51',
        ]));

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(TipoCurso::class, $result->getData());
    }
}
