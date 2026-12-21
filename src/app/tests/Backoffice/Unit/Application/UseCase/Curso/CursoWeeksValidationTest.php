<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso;

use Backoffice\Application\UseCase\Curso\Create\CreateCursoCommand;
use Backoffice\Application\UseCase\Curso\Create\CreateCursoUseCase;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoCommand;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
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

    public function operations(): array { return [['create'], ['update']]; }

    /** @dataProvider invalidNumericValues */
    public function testInvalidHoursAndYearDoNotSave(string $operation, string $field, string $value): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::never())->method($operation === 'create' ? 'insert' : 'update');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->expects(self::never())->method('findSemanaByNumeroIncludingInactive');
        $result = $this->execute($operation, $repository, $uimp, '1', [$field => $value]);
        self::assertTrue($result->isFailure());
        self::assertSame('backoffice.cursos.messages.invalid_' . $field, $result->getMeta()['errors'][$field]);
    }

    public function invalidNumericValues(): array
    {
        return [
            ['create', 'numhor', '-1'], ['update', 'numhor', '-1'],
            ['create', 'anio', '0'], ['update', 'anio', '0'],
            ['create', 'anio', '-2022'], ['update', 'anio', '-2022'],
        ];
    }

    /** @dataProvider operations */
    public function testZeroHoursCanBeSaved(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::once())->method($operation === 'create' ? 'insert' : 'update');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn((object) ['numero' => 1]);
        self::assertTrue($this->execute($operation, $repository, $uimp, '1', ['numhor' => '0'])->isSuccess());
    }

    /** @dataProvider operations */
    public function testMissingTypeDoesNotSave(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::never())->method($operation === 'create' ? 'insert' : 'update');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn((object) ['numero' => 1]);
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findOneByCodNum')->with('51')->willReturn(null);
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'desces' => 'Descripcion', 'descen' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codnum' => '51', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '1', 'mes' => '6', 'anio' => '2026'];
        $result = $operation === 'create'
            ? (new CreateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $tipos))->execute(CreateCursoCommand::fromArray($data))
            : (new UpdateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $tipos))->execute('1', UpdateCursoCommand::fromArray($data));
        self::assertSame('backoffice.cursos.messages.invalid_type_year', $result->getMeta()['errors']['tipo_codnum']);
    }

    /** @dataProvider operations */
    public function testTypeFromAnotherYearIsRejected(string $operation): void
    {
        $repository = $this->repository($operation);
        $repository->expects(self::never())->method($operation === 'create' ? 'insert' : 'update');
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn((object) ['numero' => 1]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->with('42')->willReturn(TipoCurso::create('42', 'Tipo', null, null, null, 'S', '48', '2025-26'));
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codnum' => '42', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '1', 'mes' => '6', 'anio' => '2026'];
        $case = $operation === 'create'
            ? new CreateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $types)
            : new UpdateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $types);
        $result = $operation === 'create' ? $case->execute(CreateCursoCommand::fromArray($data)) : $case->execute('1', UpdateCursoCommand::fromArray($data));
        self::assertSame('backoffice.cursos.messages.invalid_type_year', $result->getMeta()['errors']['tipo_codnum']);
    }

    public function testUpdatePreservesAnInactiveTypeByCodnum(): void
    {
        $repository = $this->repository('update');
        $repository->expects(self::once())->method('update')->with(self::callback(static function (Curso $curso): bool {
            return $curso->getTipoCursoCodnum() === '42' && $curso->getTipoCodalf() === '48';
        }));
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->method('findSemanaByNumeroIncludingInactive')->willReturn((object) ['numero' => 1]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->with('42')->willReturn(TipoCurso::create('42', 'Tipo', null, null, null, 'N', '48', '2026-27'));
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codnum' => '42', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '1', 'mes' => '6', 'anio' => '2026'];
        self::assertTrue((new UpdateCursoUseCase($repository, ValidatorFactory::create(), $uimp, $types))->execute('1', UpdateCursoCommand::fromArray($data))->isSuccess());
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
        $tipos->method('findOneByCodNum')->with('42')->willReturn(TipoCurso::create('42', 'Tipo', null, null, null, 'S', '48', '2026-27'));
        $data = ['codalf' => 'new', 'nomes' => 'Nuevo', 'nomen' => 'New', 'desces' => 'Descripcion', 'descen' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codnum' => '42', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => '1', 'mes' => '6', 'anio' => '2026'];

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

    private function execute(string $operation, CursoRepositoryInterface $repository, UimpRepositoryInterface $uimp, string $weeks, array $overrides = [])
    {
        $data = ['codalf' => '1', 'nomes' => 'Nombre', 'nomen' => 'Name', 'desces' => 'Descripción', 'descen' => 'Description', 'centro' => '2', 'any_anyaca' => '2026-27', 'tipo_codnum' => '42', 'fecha_inicio' => '15/06/26', 'fecha_fin' => '26/06/26', 'numhor' => '50', 'num_semanas' => $weeks, 'mes' => '6', 'anio' => '2026'];
        $data = array_merge($data, $overrides);
        $validator = ValidatorFactory::create();
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findOneByCodNum')->with('42')->willReturn(TipoCurso::create('42', 'Tipo', null, null, null, 'S', '48', '2026-27'));
        return $operation === 'create'
            ? (new CreateCursoUseCase($repository, $validator, $uimp, $tipos))->execute(CreateCursoCommand::fromArray($data))
            : (new UpdateCursoUseCase($repository, $validator, $uimp, $tipos))->execute('1', UpdateCursoCommand::fromArray($data));
    }
}
