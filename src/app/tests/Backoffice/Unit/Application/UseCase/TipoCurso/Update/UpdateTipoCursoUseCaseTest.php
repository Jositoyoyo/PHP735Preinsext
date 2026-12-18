<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Update;

use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdateTipoCursoUseCaseTest extends TestCase
{
    public function testUpdateRejectsMissingTipoCurso(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn(null);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');

        $result = (new UpdateTipoCursoUseCase($repository, $validator))->execute(
            '10', UpdateTipoCursoCommand::fromArray(['codalf' => 'CUCE', 'nomes' => 'Curso'])
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.tipos_curso.messages.not_found', $result->getMessage());
    }

    public function testUpdatePersistsNewTipoCursoData(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn(TipoCurso::create('10', 'OLD', 'Old', null, null, null, 'S', '51'));
        $repository->expects(self::once())->method('update')->with(self::callback(function (TipoCurso $tipoCurso): bool {
            return $tipoCurso->getCodnum() === '10' && $tipoCurso->getCodalf() === 'CEFE' && !$tipoCurso->isActivo();
        }));
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new UpdateTipoCursoUseCase($repository, $validator))->execute('10', UpdateTipoCursoCommand::fromArray([
            'codalf' => 'CEFE', 'nomes' => 'Fines especificos', 'tipo_codalf' => '51',
        ]));

        self::assertTrue($result->isSuccess());
        self::assertSame('CEFE', $result->getData()->getCodalf());
    }
}
