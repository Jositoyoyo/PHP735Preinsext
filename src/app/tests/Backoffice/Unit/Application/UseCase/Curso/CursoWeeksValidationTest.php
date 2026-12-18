<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso;

use Backoffice\Application\UseCase\Curso\Create\CreateCursoCommand;
use Backoffice\Application\UseCase\Curso\Create\CreateCursoUseCase;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoCommand;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoSemanaInvalidaException;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;

class CursoWeeksValidationTest extends TestCase
{
    /** @dataProvider operations */
    public function testExistingWeekIncludingInactiveIsAccepted(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::once())->method($operation === 'create' ? 'insert' : 'update');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->expects(self::once())->method('findSemanaByNumeroIncludingInactive')->with('1')->willReturn((object) ['numero' => 1, 'activo' => 'N']);
        self::assertTrue($this->execute($operation, $repository, $uimp, '1')->isSuccess());
    }

    /** @dataProvider operations */
    public function testMissingWeekDoesNotSave(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::never())->method($operation === 'create' ? 'insert' : 'update');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn(null);
        $result = $this->execute($operation, $repository, $uimp, '5');
        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.cursos.messages.invalid_weeks', $result->getMeta()['errors']['num_semanas']);
    }

    /** @dataProvider operations */
    public function testForeignKeyRaceShowsFieldError(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->method($operation === 'create' ? 'insert' : 'update')->willThrowException(new CursoSemanaInvalidaException());
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn((object) ['numero' => 2]);
        $result = $this->execute($operation, $repository, $uimp, '2');
        self::assertSame('backoffice.cursos.messages.invalid_weeks', $result->getMeta()['errors']['num_semanas']);
    }

    public function operations(): array { return [['create'], ['update']]; }

    private function repository(string $operation): CursoRepositoryInterface
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        if ($operation === 'update') {
            $repository->method('findOneByCodnum')->willReturn(Curso::add('1', 'Nombre', 'Name', 'Descripción', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '2', '6', '2026'));
        }
        return $repository;
    }

    private function execute(string $operation, CursoRepositoryInterface $repository, UimpRepositoryInterface $uimp, string $weeks)
    {
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'desces' => 'Descripción', 'descen' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codalf' => '48', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => $weeks, 'mes' => '6', 'anio' => '2026'];
        $validator = ValidatorFactory::create();
        return $operation === 'create'
            ? (new CreateCursoUseCase($repository, $validator, $uimp))->execute(CreateCursoCommand::fromArray($data))
            : (new UpdateCursoUseCase($repository, $validator, $uimp))->execute('1', UpdateCursoCommand::fromArray($data));
    }
}
