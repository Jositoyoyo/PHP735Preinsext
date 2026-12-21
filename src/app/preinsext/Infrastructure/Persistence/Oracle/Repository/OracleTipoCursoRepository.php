<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Application\ReadModel\TipoCursoReadModel;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Preinsext\Infrastructure\Persistence\Mapper\TipoCursoReadModelMapper;

class OracleTipoCursoRepository implements TipoCursoRepositoryInterface
{

    /** @var PrextTipocurso */
    private $vprext_tipocurso;

    public function __construct(PrextTipocurso $vprext_tipocurso)
    {
        $this->vprext_tipocurso = $vprext_tipocurso;
    }

    public function findAll(): array
    {
        return TipoCursoReadModelMapper::mapRowsToEntity(
            $this->vprext_tipocurso->findAll()
        );
    }

    public function findActive(string $anyAnyaca): array
    {
        return TipoCursoReadModelMapper::mapRowsToEntity(
            $this->vprext_tipocurso->findActive($anyAnyaca)
        );
    }

    public function findOneByCodNum(string $codnum): ?TipoCursoReadModel
    {
        return TipoCursoReadModelMapper::mapRowToEntity(
            $this->vprext_tipocurso->findOneByCodNum($codnum)
        );
    }

    public function findActiveByAnyoAndTipo(string $anyAnyaca, string $tipoCodalf): ?TipoCursoReadModel
    {
        return TipoCursoReadModelMapper::mapRowToEntity(
            $this->vprext_tipocurso->findActiveByAnyoAndTipo($anyAnyaca, $tipoCodalf)
        );
    }


}
