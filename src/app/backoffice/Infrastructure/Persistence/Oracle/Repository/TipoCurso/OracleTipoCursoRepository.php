<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoMapper;

class OracleTipoCursoRepository implements TipoCursoRepositoryInterface
{
    private $tiposCurso;

    public function __construct(PrextTipocurso $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function findActive(): array
    {
        return TipoCursoMapper::mapRowsToEntity($this->tiposCurso->findActive());
    }

    public function findAll(): array
    {
        return TipoCursoMapper::mapRowsToEntity($this->tiposCurso->findAll());
    }

    public function findOneByCodNum(string $codnum): ?TipoCurso
    {
        return TipoCursoMapper::mapRowToEntity($this->tiposCurso->findOneByCodNum($codnum));
    }

    public function findOneByTipoCodalf(string $tipoCodalf): ?TipoCurso
    {
        return TipoCursoMapper::mapRowToEntity($this->tiposCurso->findOneByTipoCodalf($tipoCodalf));
    }

    public function insert(TipoCurso $tipoCurso): void
    {
        $this->tiposCurso->insert($this->toArray($tipoCurso));
    }

    public function update(TipoCurso $tipoCurso): void
    {
        $this->tiposCurso->update((string) $tipoCurso->getCodnum(), $this->toArray($tipoCurso));
    }

    public function open(TipoCurso $tipoCurso): void
    {
        $this->tiposCurso->setActive((string) $tipoCurso->getCodnum(), 'S');
    }

    public function delete(TipoCurso $tipoCurso): void
    {
        $this->tiposCurso->delete((string) $tipoCurso->getCodnum());
    }

    public function close(TipoCurso $tipoCurso): void
    {
        $this->tiposCurso->setActive((string) $tipoCurso->getCodnum(), 'N');
    }

    private function toArray(TipoCurso $tipoCurso): array
    {
        return [
            'nomes' => $tipoCurso->getNomes(),
            'nomen' => $tipoCurso->getNomen(),
            'desces' => $tipoCurso->getDesces(),
            'descen' => $tipoCurso->getDescen(),
            'activo' => $tipoCurso->getActivo(),
            'tipo_codalf' => $tipoCurso->getTipoCodalf(),
            'any_anyaca' => $tipoCurso->getAnyAnyaca(),
        ];
    }
}
