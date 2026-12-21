<?php

namespace Backoffice\Domain\Repository\Curso;

use Backoffice\Domain\Entity\Curso\Curso;

interface CursoRepositoryInterface
{
    public function findAll(): array;

    public function findByAnyoAcademico(string $anyAnyaca): array;

    public function findActiveByAnyoAndTipo(string $anyAnyaca, string $tipoCodnum): array;
    
    public function findOneByCodalfAndAnyoAcademico(string $codalf, string $anyAnyaca): ?Curso;

    public function findLatest(string $limit): array;

    public function findOneByCodnum(string $codnum): ?Curso;

    public function existsAny(): bool;

    public function existsByImportKey(string $codalf, string $numSemanas, string $mes, string $anio, string $anyAnyaca, string $tipoCodnum): bool;

    public function insert(Curso $curso): void;

    public function update(Curso $curso): void;

    public function delete(Curso $curso): void;

    public function activate(Curso $curso): void;

    public function deactivate(Curso $curso): void;

}
