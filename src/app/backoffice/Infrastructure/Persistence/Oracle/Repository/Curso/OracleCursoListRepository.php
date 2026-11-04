<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Curso;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\Abstractions\Persistence\Curso\CursoListRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Curso\CursoListItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCursos;

class OracleCursoListRepository implements CursoListRepositoryInterface
{
    /** @var PrextCursos */
    private $cursos;

    public function __construct(PrextCursos $cursos)
    {
        $this->cursos = $cursos;
    }

    /**
     * @return \Backoffice\Application\ReadModel\Curso\CursoListItemReadModel[]
     */
    public function findByCriteria(CursoListCriteria $criteria): array
    {
        return CursoListItemMapper::mapRows($this->cursos->findByAnyoAcademico($criteria->getAnyoAcademico()));
    }
}
