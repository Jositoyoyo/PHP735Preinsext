<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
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

    public function findOneByCodalf(string $codalf): ?TipoCurso
    {
        return TipoCursoMapper::mapRowToEntity($this->tiposCurso->findOneByCodalf($codalf));
    }

    public function findOneByTipoCodalf(string $tipoCodalf): ?TipoCurso
    {
        return TipoCursoMapper::mapRowToEntity($this->tiposCurso->findOneByTipoCodalf($tipoCodalf));
    }

    public function insert(TipoCurso $tipoCurso): void
    {
        try {
            $this->tiposCurso->insert($this->toArray($tipoCurso));
        } catch (\Throwable $exception) {
            $this->rethrowDuplicate($exception);
        }
    }

    public function update(TipoCurso $tipoCurso): void
    {
        try {
            $this->tiposCurso->update((string) $tipoCurso->getCodnum(), $this->toArray($tipoCurso));
        } catch (\Throwable $exception) {
            $this->rethrowDuplicate($exception);
        }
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

    private function rethrowDuplicate(\Throwable $exception): void
    {
        $message = $exception->getMessage();
        if (stripos($message, 'ORA-00001') !== false) {
            if (stripos($message, 'PREXT_TIPOSCURSO_PK') !== false) {
                throw new DuplicateTipoCursoException('tipo_codalf', $exception);
            }
            if (stripos($message, 'PREXT_TIPOSCURSO_UK1') !== false) {
                throw new DuplicateTipoCursoException('codalf', $exception);
            }
        }
        throw $exception;
    }

    private function toArray(TipoCurso $tipoCurso): array
    {
        return [
            'codalf' => $tipoCurso->getCodalf(),
            'nomes' => $tipoCurso->getNomes(),
            'nomen' => $tipoCurso->getNomen(),
            'desces' => $tipoCurso->getDesces(),
            'descen' => $tipoCurso->getDescen(),
            'activo' => $tipoCurso->getActivo(),
            'tipo_codalf' => $tipoCurso->getTipoCodalf(),
        ];
    }
}
