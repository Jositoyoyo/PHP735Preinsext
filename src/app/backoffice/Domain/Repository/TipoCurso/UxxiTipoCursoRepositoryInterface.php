<?php

namespace Backoffice\Domain\Repository\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\UxxiTipoCurso;

interface UxxiTipoCursoRepositoryInterface
{
    /** @return UxxiTipoCurso[] */
    public function findAll(): array;
}
