<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Update;

use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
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
        $current = TipoCurso::create('10', 'Old', null, null, null, 'S', '51', '2026-27');
        $repository->method('findOneByCodNum')->willReturn($current);
        $repository->expects(self::once())->method('findByTipoAndAnyo')->with('51', '2026-27')->willReturn($current);
        $repository->expects(self::once())->method('update')->with(self::callback(function (TipoCurso $tipoCurso): bool {
            return $tipoCurso->getCodnum() === '10' && $tipoCurso->getTipoCodalf() === '51' && !$tipoCurso->isActivo();
        }));
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new UpdateTipoCursoUseCase($repository, $validator))->execute('10', UpdateTipoCursoCommand::fromArray([
            'codalf' => 'CEFE', 'nomes' => 'Fines especificos', 'tipo_codalf' => '51',
        ]));

        self::assertTrue($result->isSuccess());
        self::assertSame('51', $result->getData()->getTipoCodalf());
    }

    public function testUpdateRejectsOtherTypeInSameYear(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn(TipoCurso::create('10', 'Old', null, null, null, 'S', '51', '2026-27'));
        $repository->expects(self::once())->method('findByTipoAndAnyo')->with('48', '2026-27')
            ->willReturn(TipoCurso::create('11', 'Other', null, null, null, 'S', '48', '2026-27'));
        $repository->expects(self::never())->method('update');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $result = (new UpdateTipoCursoUseCase($repository, $validator))->execute('10', UpdateTipoCursoCommand::fromArray(['tipo_codalf' => '48']));
        self::assertSame('backoffice.tipos_curso.messages.tipo_exists', $result->getMeta()['errors']['tipo_codalf']);
    }

    public function testUpdateReportsConcurrentDuplicate(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn(TipoCurso::create('10', 'Old', null, null, null, 'S', '51', '2026-27'));
        $repository->method('findByTipoAndAnyo')->willReturn(null);
        $repository->method('update')->willThrowException(new DuplicateTipoCursoException());
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $result = (new UpdateTipoCursoUseCase($repository, $validator))->execute('10', UpdateTipoCursoCommand::fromArray(['tipo_codalf' => '48']));
        self::assertSame('backoffice.tipos_curso.messages.tipo_exists', $result->getMeta()['errors']['tipo_codalf']);
    }
}
