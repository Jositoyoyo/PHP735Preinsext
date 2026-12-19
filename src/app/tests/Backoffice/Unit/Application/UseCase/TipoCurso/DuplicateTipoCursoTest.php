<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Create\TipoCursoCodeGenerator;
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
    public function testRetriesExistingCodeAndConcurrentCollision(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::exactly(3))->method('findOneByCodalf')->willReturnOnConsecutiveCalls($this->entity('2'), null, null);
        $calls = 0;
        $repository->expects(self::exactly(2))->method('insert')->willReturnCallback(static function (TipoCurso $tipo) use (&$calls): void {
            if ($calls++ === 0) {
                throw new DuplicateTipoCursoException('codalf', new \RuntimeException());
            }
            self::assertSame('CCCCCCCCCC', $tipo->getCodalf());
        });
        $generator = $this->createMock(TipoCursoCodeGenerator::class);
        $generator->expects(self::exactly(3))->method('generate')->willReturnOnConsecutiveCalls('AAAAAAAAAA', 'BBBBBBBBBB', 'CCCCCCCCCC');
        $result = (new CreateTipoCursoUseCase($repository, $this->validator(), $generator))->execute($this->command(false));
        self::assertTrue($result->isSuccess());
        self::assertSame('CCCCCCCCCC', $result->getData()->getCodalf());
    }

    public function testReturnsErrorAfterTenCollisions(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::exactly(10))->method('findOneByCodalf')->willReturn($this->entity('2'));
        $repository->expects(self::never())->method('insert');
        $generator = $this->createMock(TipoCursoCodeGenerator::class);
        $generator->expects(self::exactly(10))->method('generate')->willReturn('AAAAAAAAAA');
        $result = (new CreateTipoCursoUseCase($repository, $this->validator(), $generator))->execute($this->command(false));
        self::assertSame('backoffice.tipos_curso.messages.code_generation_failed', $result->getMessage());
    }

    public function testDuplicateTypeIsNotRetried(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('insert')->willThrowException(new DuplicateTipoCursoException('tipo_codalf', new \RuntimeException()));
        $generator = $this->createMock(TipoCursoCodeGenerator::class);
        $generator->expects(self::once())->method('generate')->willReturn('AAAAAAAAAA');
        $result = (new CreateTipoCursoUseCase($repository, $this->validator(), $generator))->execute($this->command(false));
        self::assertArrayHasKey('tipo_codalf', $result->getMeta()['errors']);
    }

    public function testExistingTypeDoesNotPreventCreation(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByTipoCodalf')->willReturn($this->entity('2'));
        $generator = $this->createMock(TipoCursoCodeGenerator::class);
        $generator->expects(self::once())->method('generate')->willReturn('AAAAAAAAAA');
        $repository->expects(self::once())->method('insert');
        $result = (new CreateTipoCursoUseCase($repository, $this->validator(), $generator))->execute($this->command(false));
        self::assertTrue($result->isSuccess());
    }

    public function testUpdatePreservesCodeEvenWhenCommandIsManipulated(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn($this->entity('1'));
        $repository->method('findOneByTipoCodalf')->willReturn($this->entity('1'));
        $repository->expects(self::once())->method('update')->with(self::callback(static function (TipoCurso $tipo): bool { return $tipo->getCodalf() === 'AU'; }));
        $result = (new UpdateTipoCursoUseCase($repository, $this->validator()))->execute('1', $this->command(true));
        self::assertSame('AU', $result->getData()->getCodalf());
    }

    public function testGeneratorProducesTenUppercaseAlphanumericCharacters(): void
    {
        self::assertSame(1, preg_match('/^[A-Z0-9]{10}$/D', (new TipoCursoCodeGenerator())->generate()));
    }

    private function validator(): ValidatorInterface
    {
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        return $validator;
    }

    private function command(bool $update): CreateTipoCursoCommand
    {
        $data = ['codalf' => 'TAMPERED', 'nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '48'];
        return $update ? UpdateTipoCursoCommand::fromArray($data) : CreateTipoCursoCommand::fromArray($data);
    }

    private function entity(string $id): TipoCurso
    {
        return TipoCurso::create($id, 'AU', 'Curso', 'Course', 'Descripcion', 'Description', 'N', '48');
    }
}
