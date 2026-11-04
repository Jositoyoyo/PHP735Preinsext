<?php

namespace Backoffice\Application\Service\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;

class PeriodoAcademicoSelector
{
    /**
     * @param Periodo[] $periodos
     */
    public function select(array $periodos, ?string $requestedCodnum = null, ?string $storedCodnum = null): ?Periodo
    {
        if (count($periodos) === 0) {
            return null;
        }

        if ($requestedCodnum !== null) {
            $requested = $this->findByCodnum($periodos, $requestedCodnum);
            if ($requested !== null) {
                return $requested;
            }
        }

        if ($storedCodnum !== null) {
            $stored = $this->findByCodnum($periodos, $storedCodnum);
            if ($stored !== null) {
                return $stored;
            }
        }

        foreach ($periodos as $periodo) {
            if ($periodo->isAbierto()) {
                return $periodo;
            }
        }

        return $periodos[0];
    }

    /**
     * @param Periodo[] $periodos
     */
    private function findByCodnum(array $periodos, string $codnum): ?Periodo
    {
        foreach ($periodos as $periodo) {
            if ($periodo->getCodnum() === $codnum) {
                return $periodo;
            }
        }

        return null;
    }
}
