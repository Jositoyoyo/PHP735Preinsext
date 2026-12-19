<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Domain\Repository\TipoCurso\InvalidTipoCursoReferenceException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoMapper;

class OracleTipoCursoRepository implements TipoCursoRepositoryInterface
{
    /** @var PrextTipocurso */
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

    public function findByTipoAndAnyo(string $tipoCodalf, string $anyAnyaca): ?TipoCurso
    {
        return TipoCursoMapper::mapRowToEntity($this->tiposCurso->findByTipoAndAnyo($tipoCodalf, $anyAnyaca));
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

    private function rethrowDuplicate(\Throwable $exception): void
    {
        $message = $exception->getMessage();
        if (stripos($message, 'ORA-00001') !== false && preg_match('/\bPREXT_TIPOSCURSO_UK1\b/i', $message)) {
            throw new DuplicateTipoCursoException('Duplicate course type for academic year.', 0, $exception);
        }
        if (stripos($message, 'ORA-02291') !== false && preg_match('/\bPREXT_TIPOSCURSO_FK1\b/i', $message)) {
            throw new InvalidTipoCursoReferenceException('The course type references an unavailable record.', 0, $exception);
        }
        throw $exception;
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
