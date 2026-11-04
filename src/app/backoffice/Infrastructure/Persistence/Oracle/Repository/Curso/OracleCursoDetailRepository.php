<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso;

use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\Curso\CursoDetailRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Curso\CursoDetailMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;

class OracleCursoDetailRepository implements CursoDetailRepositoryInterface
{
    /** @var PrextCursos */
    private $cursos;

    public function __construct(PrextCursos $cursos)
    {
        $this->cursos = $cursos;
    }

    public function findByCodnum(string $codnum): ?CursoDetailReadModel
    {
        return CursoDetailMapper::mapRow($this->cursos->findByCodnum($codnum));
    }
}
