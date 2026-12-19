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
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;

class CursoWeeksValidationTest extends TestCase
{
    /** @dataProvider operations */
    public function testExistingWeekIncludingInactiveIsAccepted(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::once())->method($operation === 'create' ? 'insert' : 'update')->with(self::callback(static function (Curso $curso): bool {
            return $curso->getTipoCursoCodnum() === '42' && $curso->getTipoCodalf() === '48' && $curso->getCodalf() === '1';
        }));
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

    /** @dataProvider invalidTypes */
    public function testMissingOrInvalidTypeDoesNotSave(?TipoCurso $tipo): void
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->expects(self::never())->method('insert');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn((object) ['numero' => 1]);
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findByTipoAndAnyo')->with('51', '2026-27')->willReturn($tipo);
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'desces' => 'Descripcion', 'descen' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codalf' => '51', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '1', 'mes' => '6', 'anio' => '2026'];
        $result = (new CreateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $tipos))->execute(CreateCursoCommand::fromArray($data));
        self::assertSame('backoffice.cursos.messages.invalid_type_year', $result->getMeta()['errors']['tipo_codalf']);
    }

    public function invalidTypes(): array
    {
        return [[null], [TipoCurso::create(null, 'Tipo', null, null, null, 'S', '51', '2026-27')], [TipoCurso::create('abc', 'Tipo', null, null, null, 'S', '51', '2026-27')]];
    }

    public function testEditingCoursePreservesIdentifierAndActiveStatus(): void
    {
        $curso = Curso::create('9', '1', 'Nombre', 'Name', 'Descripcion', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '2', '6', '2026', 'N');
        $updated = $curso->actualizar('1', 'Nuevo', 'New', 'Descripcion', 'Description', '2', '2026-27', '51', '15/06/26', '26/06/26', '50', '2', '6', '2026', '42');
        self::assertSame('9', $updated->getCodnum());
        self::assertSame('N', $updated->getActivo());
        self::assertSame('42', $updated->getTipoCursoCodnum());
        self::assertSame('51', $updated->getTipoCodalf());
    }

    public function testUpdatePersistsAndReturnsChangedCourse(): void
    {
        $original = Curso::create('9', 'old', 'Anterior', 'Old', 'Descripcion', 'Description', '2', '2026-27', '48', '15/06/26', '26/06/26', '50', '2', '6', '2026', 'N');
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('9')->willReturn($original);
        $repository->expects(self::once())->method('update')->with(self::callback(static function (Curso $curso): bool {
            return $curso->getCodnum() === '9' && $curso->getActivo() === 'N'
                && $curso->getCodalf() === 'new' && $curso->getNomes() === 'Nuevo'
                && $curso->getNumSemanas() === '1' && $curso->getTipoCursoCodnum() === '42'
                && $curso->getDesces() === 'Descripcion' && $curso->getDescen() === 'Description';
        }));
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->with('1')->willReturn((object) ['numero' => 1]);
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findByTipoAndAnyo')->with('48', '2026-27')->willReturn(TipoCurso::create('42', 'Tipo', null, null, null, 'S', '48', '2026-27'));
        $data = ['codalf' => 'new', 'nomes' => 'Nuevo', 'nomen' => 'New', 'desces' => 'Descripcion', 'descen' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codalf' => '48', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '1', 'mes' => '6', 'anio' => '2026'];

        $result = (new UpdateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $tipos))->execute('9', UpdateCursoCommand::fromArray($data));

        self::assertTrue($result->isSuccess());
        self::assertSame('Nuevo', $result->getData()->getNomes());
    }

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
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findByTipoAndAnyo')->with('48', '2026-27')->willReturn(TipoCurso::create('42', 'Tipo', null, null, null, 'S', '48', '2026-27'));
        return $operation === 'create'
            ? (new CreateCursoUseCase($repository, $validator, $uimp, $tipos))->execute(CreateCursoCommand::fromArray($data))
            : (new UpdateCursoUseCase($repository, $validator, $uimp, $tipos))->execute('1', UpdateCursoCommand::fromArray($data));
    }
}
