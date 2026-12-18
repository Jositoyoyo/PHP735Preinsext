<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextUxxiPlanes extends OracleDatabase
{
    public function findByYearAndCode(string $year, ?string $code): array
    {
        $sql = 'SELECT * FROM uimpadm.vprext_uxxi_planes WHERE any_anyaca = :any_anyaca';
        if ($code !== null) {
            $sql .= ' AND codalf = :codalf';
        }
        $sql .= ' ORDER BY codalf, fecha_inicio, tipo_codalf';
        $this->query->prepare($sql);
        $this->query->bindParam(':any_anyaca', $year);
        if ($code !== null) {
            $this->query->bindParam(':codalf', $code);
        }
        return $this->query->execute()->fetchObjectAll();
    }
    public function findByAnyAnyaca(string $any_anyaca): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_uxxi_planes WHERE any_anyaca = :any_anyaca";
        $this->query->prepare($sql);
        $this->query->bindParam(':any_anyaca', $any_anyaca);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findByAnyAnyacaAndFechaInicioBetween(string $any_anyaca, string $fechaDesde, string $fechaHasta): array
    {
        $sql = "SELECT *
                FROM uimpadm.vprext_uxxi_planes
                WHERE any_anyaca = :any_anyaca
                  AND fecha_inicio >= TO_DATE(:fecha_desde, 'YYYY-MM-DD')
                  AND fecha_inicio <= TO_DATE(:fecha_hasta, 'YYYY-MM-DD')";

        $this->query->prepare($sql);
        $this->query->bindParam(':any_anyaca', $any_anyaca);
        $this->query->bindParam(':fecha_desde', $fechaDesde);
        $this->query->bindParam(':fecha_hasta', $fechaHasta);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findByCodalf(string $codalf): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_uxxi_planes WHERE codalf = :codalf";
        $this->query->prepare($sql);
        $this->query->bindParam(':codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }
}
