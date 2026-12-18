<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class DuplicateTipoCursoTest extends TestCase
{
    /** @dataProvider duplicateFields */
    public function testCreateRejectsDuplicatesBeforeInsert(string $field, string $method): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method($method)->willReturn($this->entity('2'));
        $repository->expects(self::never())->method('insert');
        $result = (new CreateTipoCursoUseCase($repository, $this->validator()))->execute($this->command(false));
        self::assertTrue($result->isFailure());
        self::assertArrayHasKey($field, $result->getMeta()['errors']);
    }

    /** @dataProvider duplicateFields */
    public function testUpdateRejectsOtherRecord(string $field, string $method): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn($this->entity('1'));
        $repository->method($method)->willReturn($this->entity('2'));
        $repository->expects(self::never())->method('update');
        $result = (new UpdateTipoCursoUseCase($repository, $this->validator()))->execute('1', $this->command(true));
        self::assertArrayHasKey($field, $result->getMeta()['errors']);
    }

    public function testUpdateAllowsSameRecordForBothValues(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn($this->entity('1'));
        $repository->method('findOneByTipoCodalf')->willReturn($this->entity('1'));
        $repository->method('findOneByCodalf')->willReturn($this->entity('1'));
        $repository->expects(self::once())->method('update');
        self::assertTrue((new UpdateTipoCursoUseCase($repository, $this->validator()))->execute('1', $this->command(true))->isSuccess());
    }

    /** @dataProvider duplicateFields */
    public function testConcurrentConstraintFailureMapsToField(string $field, string $method): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('insert')->willThrowException(new DuplicateTipoCursoException($field, new \RuntimeException()));
        $result = (new CreateTipoCursoUseCase($repository, $this->validator()))->execute($this->command(false));
        self::assertArrayHasKey($field, $result->getMeta()['errors']);
    }

    /** @dataProvider duplicateFields */
    public function testConcurrentUpdateFailureMapsToField(string $field, string $method): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn($this->entity('1'));
        $repository->method('update')->willThrowException(new DuplicateTipoCursoException($field, new \RuntimeException()));
        $result = (new UpdateTipoCursoUseCase($repository, $this->validator()))->execute('1', $this->command(true));
        self::assertArrayHasKey($field, $result->getMeta()['errors']);
    }

    public function duplicateFields(): array
    {
        return ['type' => ['tipo_codalf', 'findOneByTipoCodalf'], 'code' => ['codalf', 'findOneByCodalf']];
    }

    private function validator(): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        return $validator;
    }

    private function command(bool $update): CreateTipoCursoCommand
    {
        $data = ['codalf' => 'AU', 'nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '48'];
        return $update ? UpdateTipoCursoCommand::fromArray($data) : CreateTipoCursoCommand::fromArray($data);
    }

    private function entity(string $id): TipoCurso
    {
        return TipoCurso::create($id, 'AU', 'Curso', 'Course', 'Descripcion', 'Description', 'N', '48');
    }
}
