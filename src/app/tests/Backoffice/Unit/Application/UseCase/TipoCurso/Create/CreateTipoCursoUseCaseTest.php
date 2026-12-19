<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Create;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Domain\Repository\TipoCurso\InvalidTipoCursoReferenceException;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTipoCursoUseCaseTest extends TestCase
{
    public function testMissingPeriodIsReportedWithoutInserting(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::never())->method('insert');
        $periods = $this->createMock(PeriodoRepositoryInterface::class);
        $periods->expects(self::once())->method('findByAnyoAcademico')->with('2026-27')->willReturn(null);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $command = CreateTipoCursoCommand::fromArray(['nomes' => 'Curso', 'tipo_codalf' => '51']);
        $command->anyAnyaca = '2026-27';
        $result = (new CreateTipoCursoUseCase($repository, $validator, $periods))->execute($command);
        self::assertSame('backoffice.tipos_curso.messages.period_not_available', $result->getMessage());
    }

    public function testMissingReferenceAtInsertIsReportedWithoutDatabaseDetails(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('insert')->willThrowException(new InvalidTipoCursoReferenceException());
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $command = CreateTipoCursoCommand::fromArray(['nomes' => 'Curso', 'tipo_codalf' => '51']);
        $command->anyAnyaca = '2026-27';
        $result = (new CreateTipoCursoUseCase($repository, $validator, $this->periods()))->execute($command);
        self::assertSame('backoffice.tipos_curso.messages.reference_invalid', $result->getMessage());
    }

    /** @dataProvider duplicateCases */
    public function testDuplicateCombinationIsReported(bool $race): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $existing = TipoCurso::create('7', 'Tipo', null, null, null, 'N', '51', '2026-27');
        $repository->expects(self::once())->method('findByTipoAndAnyo')->with('51', '2026-27')->willReturn($race ? null : $existing);
        if ($race) {
            $repository->expects(self::once())->method('insert')->willThrowException(new DuplicateTipoCursoException());
        } else {
            $repository->expects(self::never())->method('insert');
        }
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $command = CreateTipoCursoCommand::fromArray(['nomes' => 'Curso', 'tipo_codalf' => '51']);
        $command->anyAnyaca = '2026-27';
        $result = (new CreateTipoCursoUseCase($repository, $validator, $this->periods()))->execute($command);
        self::assertSame('backoffice.tipos_curso.messages.tipo_exists', $result->getMeta()['errors']['tipo_codalf']);
    }

    public function duplicateCases(): array { return [['existing' => false], ['concurrent' => true]]; }

    public function testCreateRejectsMissingRequiredFields(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::never())->method('insert');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList([
            new ConstraintViolation('backoffice.tipos_curso.messages.nomes_required', null, [], null, 'nomes', null),
        ]));

        $result = (new CreateTipoCursoUseCase($repository, $validator, $this->periods()))->execute(
            CreateTipoCursoCommand::fromArray(['nomes' => 'Curso'])
        );

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.tipos_curso.messages.nomes_required', $result->getMessage());
    }

    public function testCreateTrimsDataAndPersistsTipoCurso(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::once())->method('findByTipoAndAnyo')->with('51', '2026-27')->willReturn(null);
        $repository->expects(self::once())->method('insert')->with(self::callback(function (TipoCurso $tipoCurso): bool {
            return $tipoCurso->getTipoCodalf() === '51' && $tipoCurso->getAnyAnyaca() === '2026-27' && $tipoCurso->getNomes() === 'Curso' && $tipoCurso->isActivo();
        }));
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $command = CreateTipoCursoCommand::fromArray([
            'codalf' => ' CUCE ', 'nomes' => ' Curso ', 'activo' => '1', 'tipo_codalf' => '51',
        ]);
        $command->anyAnyaca = '2026-27';
        $result = (new CreateTipoCursoUseCase($repository, $validator, $this->periods()))->execute($command);

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(TipoCurso::class, $result->getData());
    }

    private function periods(): PeriodoRepositoryInterface
    {
        $periods = $this->createMock(PeriodoRepositoryInterface::class);
        $periods->method('findByAnyoAcademico')->willReturn(new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false));
        return $periods;
    }
}
