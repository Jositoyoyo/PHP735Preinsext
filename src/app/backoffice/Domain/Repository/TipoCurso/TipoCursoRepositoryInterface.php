<?php

namespace Backoffice\Domain\Repository\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;

interface TipoCursoRepositoryInterface
{
    public function findAll(): array;
    public function findActive(): array;

    public function findOneByCodNum(string $codnum): ?TipoCurso;

    public function findOneByCodalf(string $codalf): ?TipoCurso;

    public function findOneByTipoCodalf(string $tipoCodalf): ?TipoCurso;

    public function insert(TipoCurso $tipoCurso): void;

    public function update(TipoCurso $tipoCurso): void;

    public function delete(TipoCurso $tipoCurso): void;

    public function open(TipoCurso $tipoCurso): void;

    public function close(TipoCurso $tipoCurso): void;
}
