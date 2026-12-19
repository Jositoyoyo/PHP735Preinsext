<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextPeriodos extends OracleDatabase
{
    /**
     * buscar todos los periodos
     * @return array
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_periodos ORDER BY codnum DESC FETCH FIRST 50 ROWS ONLY";
        $this->query->prepare($sql);

        return $this->query->execute()->fetchObjectAll();
    }

    public function findById(string $codnum): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_periodos WHERE codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':codnum', $codnum);

        $row = $this->query->execute()->fetchObject();
        return $row ?: null;
    }

    public function findByAnyoAcademico(string $anyoAcademico): ?object
    {
        $this->query->prepare('SELECT * FROM uimpadm.vprext_periodos WHERE any_anyaca = :anyo_academico');
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        return $this->query->execute()->fetchObject() ?: null;
    }

    public function hasTiposCurso(string $anyoAcademico): bool
    {
        $this->query->prepare('SELECT 1 FROM uimpadm.prext_tiposcurso WHERE any_anyaca = :anyo_academico AND ROWNUM = 1');
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        return (bool) $this->query->execute()->fetchObject();
    }

    public function findLatest(): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_periodos ORDER BY codnum DESC FETCH FIRST 1 ROWS ONLY";
        $this->query->prepare($sql);

        $row = $this->query->execute()->fetchObject();
        return $row ?: null;
    }

    public function findOpen(): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_periodos WHERE flgabierto = 'S' ORDER BY codnum DESC";
        $this->query->prepare($sql);

        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * buscar por la fecha dentro de un rango de fechas
     * @param string $fecha
     * @return ?object
     */
    public function findByFecha(string $fecha): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_periodos WHERE datdesde <= :fecha AND dathasta >= :fecha ORDER BY codnum DESC";
        $this->query->prepare($sql);
        $this->query->bindParam(':fecha', $fecha);

        $result = $this->query->execute()->fetchObject();
        return $result ?: null;
    }

    public function create(array $periodoData): ?object
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.crear_periodo(
            :p_descperiodo,
            :p_datdesde,
            :p_dathasta,
            :p_any_anyaca,
            :p_codnum
        ); END;';

        $inputParams = [
            [':p_descperiodo', $periodoData['descripcion'], 255],
            [':p_datdesde', $periodoData['fecha_desde'], 10],
            [':p_dathasta', $periodoData['fecha_hasta'], 10],
            [':p_any_anyaca', $periodoData['anyo_academico'], 10],
        ];
        $outputParams = [
            [':p_codnum', 50],
        ];

        $result = $this->query->callProcedure($sql, $inputParams, $outputParams);
        $nextId = (int) ($result[':p_codnum'] ?? 0);

        return $this->findById((string) $nextId);
    }

    public function update(array $periodoData): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_periodo(
            :p_codnum,
            :p_descperiodo,
            :p_datdesde,
            :p_dathasta,
            :p_any_anyaca
        ); END;';

        $inputParams = [
            [':p_codnum', $periodoData['codnum'], 50],
            [':p_descperiodo', $periodoData['descripcion'], 255],
            [':p_datdesde', $periodoData['fecha_desde'], 10],
            [':p_dathasta', $periodoData['fecha_hasta'], 10],
            [':p_any_anyaca', $periodoData['anyo_academico'], 10],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function closeAll(): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.cerrar_periodos; END;';
        $this->query->callProcedure($sql);
    }

    public function open(string $codnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.abrir_periodo(:p_codnum); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function close(string $codnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.cerrar_periodo(:p_codnum); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }
}
