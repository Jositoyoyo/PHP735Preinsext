<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso;

use Backoffice\Domain\Repository\TipoCurso\UxxiTipoCursoRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\UxxiTipoCursoMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUxxiTipoCurso;

class OracleUxxiTipoCursoRepository implements UxxiTipoCursoRepositoryInterface
{
    /** @var PrextUxxiTipoCurso */
    private $tipos;

    public function __construct(PrextUxxiTipoCurso $tipos)
    {
        $this->tipos = $tipos;
    }

    public function findAll(): array
    {
        return UxxiTipoCursoMapper::mapRowsToEntity($this->tipos->findAll());
    }
}
