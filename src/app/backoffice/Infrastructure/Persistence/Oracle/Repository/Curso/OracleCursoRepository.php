<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso;

use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoActivoConfigurationException;
use Backoffice\Domain\Repository\Curso\CursoSemanaInvalidaException;
use Backoffice\Domain\Repository\Curso\CursoTipoInvalidoException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Backoffice\Infrastructure\Persistence\Mapper\Curso\CursoMapper;

class OracleCursoRepository implements CursoRepositoryInterface
{

    /** @var PrextCursos */
    private $cursos;

    public function __construct(PrextCursos $cursos)
    {
        $this->cursos = $cursos;
    }

    public function findAll(): array
    {
        return CursoMapper::mapRowsToEntity($this->cursos->findAll());
    }

    public function findByAnyoAcademico(string $anyAnyaca): array
    {
        return CursoMapper::mapRowsToEntity($this->cursos->findByAnyoAcademico($anyAnyaca));
    }

    public function findActiveByAnyoAndTipo(string $anyAnyaca, string $tipoCodnum): array
    {
        return CursoMapper::mapRowsToEntity($this->cursos->findActiveByAnyoAndTipo($anyAnyaca, $tipoCodnum));
    }

    public function findOneByCodalfAndAnyoAcademico(string $codalf, string $anyAnyaca): ?Curso
    {
        return CursoMapper::mapRowToEntity($this->cursos->findOneByCodalfAndAnyoAcademico($codalf, $anyAnyaca));
    }

    public function findLatest(string $limit): array
    {
        return CursoMapper::mapRowsToEntity($this->cursos->findLatest($limit));
    }

    public function findOneByCodnum(string $codnum): ?Curso
    {
        return CursoMapper::mapRowToEntity($this->cursos->findByCodnum($codnum));
    }

    public function existsAny(): bool
    {
        return $this->cursos->existsAny();
    }

    public function existsByImportKey(string $codalf, string $numSemanas, string $mes, string $anio, string $anyAnyaca, string $tipoCodalf): bool
    {
        return $this->cursos->existsByImportKey(
            $codalf,
            $numSemanas,
            $mes,
            $anio,
            $anyAnyaca,
            $tipoCodalf
        );
    }

    public function insert(Curso $curso): void
    {
        $this->cursos->insert([
            'tipocurso_codnum' => $curso->getTipoCursoCodnum(),
            'codalf' => $curso->getCodalf(),
            'nomes' => $curso->getNomes(),
            'nomen' => $curso->getNomen(),
            'desc1' => $curso->getDesces(),
            'desc3' => $curso->getDescen(),
            'centro' => $curso->getCentro(),
            'any_anyaca' => $curso->getAnyAnyaca(),
            'tipo_codalf' => $curso->getTipoCodalf(),
            'fecha_inicio' => $curso->getFechaInicio(),
            'fecha_fin' => $curso->getFechaFin(),
            'numhor' => $curso->getNumhor(),
            'num_semanas' => $curso->getNumSemanas(),
            'mes' => $curso->getMes(),
            'anio' => $curso->getAnio(),
        ]);
    }

    public function update(Curso $curso): void
    {
        $this->cursos->update((string) $curso->getCodnum(), [
            'tipocurso_codnum' => $curso->getTipoCursoCodnum(),
            'codalf' => $curso->getCodalf(),
            'nomes' => $curso->getNomes(),
            'nomen' => $curso->getNomen(),
            'desc1' => $curso->getDesces(),
            'desc3' => $curso->getDescen(),
            'centro' => $curso->getCentro(),
            'any_anyaca' => $curso->getAnyAnyaca(),
            'tipo_codalf' => $curso->getTipoCodalf(),
            'fecha_inicio' => $curso->getFechaInicio(),
            'fecha_fin' => $curso->getFechaFin(),
            'numhor' => $curso->getNumhor(),
            'num_semanas' => $curso->getNumSemanas(),
            'mes' => $curso->getMes(),
            'anio' => $curso->getAnio(),
        ]);
    }

    private function rethrowPersistenceError(\Throwable $exception): void
    {
        $message = strtoupper($exception->getMessage());
        if (strpos($message, 'ORA-02291') !== false && preg_match('/\bPREXT_CURSOS_FK3\b/', $message)) {
            throw new CursoSemanaInvalidaException('Invalid course weeks.', 0, $exception);
        }
        if (strpos($message, 'ORA-02291') !== false && preg_match('/\b(?:PREXT_CURSOS_FK1|PREXT_CURSOS_TIPO_FK2)\b/', $message)) {
            throw new CursoTipoInvalidoException('Invalid course type.', 0, $exception);
        }
        if (strpos($message, 'ORA-01400') !== false && strpos($message, 'PREXT_CURSOS') !== false && strpos($message, 'ACTIVO') !== false) {
            throw new CursoActivoConfigurationException('Course active status is missing in the database.', 0, $exception);
        }
        throw $exception;
    }

    public function delete(Curso $curso): void
    {
        $this->cursos->delete((string) $curso->getCodnum());
    }

    public function activate(Curso $curso): void
    {
        $this->cursos->activate((string) $curso->getCodnum(), 'S');
    }

    public function deactivate(Curso $curso): void
    {
        $this->cursos->activate((string) $curso->getCodnum(), 'N');
    }
}
