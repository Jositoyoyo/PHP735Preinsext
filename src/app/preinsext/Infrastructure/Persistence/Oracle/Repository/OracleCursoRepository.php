<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextCursos;
use Preinsext\Infrastructure\Persistence\Mapper\CursoReadModelMapper;

class OracleCursoRepository implements CursoRepositoryInterface
{

    /** @var PrextCursos */
    private $vprext_planespreins;

    public function __construct(PrextCursos $vprext_planespreins)
    {
        $this->vprext_planespreins = $vprext_planespreins;
    }

    /**
     * busca cursos por año academico y tipo de curso (51: CUCE, 52: CEFE)
     * @param string $any_anyaca año academico
     * @param string $tipo_codalf tipo de curso (51: CUCE, 52: CEFE)
     * @return array retorna un array de objetos
     */
    public function findByAnyAnyacaTipoCodalf(string $any_anyaca, string $tipo_codalf = '51'): array
    {
        $rows = $this->vprext_planespreins->findByAnyAnyacaTipoCodalf($any_anyaca, $tipo_codalf);
        return CursoReadModelMapper::mapRowsToEntity($rows);
    }


    /**
     * busca un curso por su código numérico
     * @param string $codnum código numérico del curso
     * @return CursoReadModel|null retorna un objeto o null si no se encuentra el curso
     */
    public function findOneByCodnum(string $codnum): ?CursoReadModel
    {
        $row = $this->vprext_planespreins->findOneByCodnum($codnum);
        return CursoReadModelMapper::mapRowToEntity($row);
    }
}
