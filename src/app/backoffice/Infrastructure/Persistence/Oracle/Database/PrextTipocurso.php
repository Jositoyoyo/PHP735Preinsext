<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextTipocurso extends OracleDatabase
{
    public function findAll(?string $anyAnyaca = null): array
    {
        $sql = 'SELECT * FROM uimpadm.vprext_tipocurso';
        if ($anyAnyaca !== null) {
            $sql .= ' WHERE any_anyaca = :any_anyaca';
        }
        $this->query->prepare($sql . ' ORDER BY codalf ASC, codnum DESC');
        if ($anyAnyaca !== null) {
            $this->query->bindParam(':any_anyaca', $anyAnyaca);
        }
        return $this->query->execute()->fetchObjectAll();
    }

    public function findActive(?string $anyAnyaca = null): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_tipocurso WHERE activo = 'S'";
        if ($anyAnyaca !== null) {
            $sql .= ' AND any_anyaca = :any_anyaca';
        }
        $this->query->prepare($sql . ' ORDER BY codalf ASC, codnum DESC');
        if ($anyAnyaca !== null) {
            $this->query->bindParam(':any_anyaca', $anyAnyaca);
        }
        return $this->query->execute()->fetchObjectAll();
    }

    public function findOneByCodNum(string $codnum): ?object
    {
        $this->query->prepare("SELECT * FROM uimpadm.vprext_tipocurso WHERE codnum = :codnum");
        $this->query->bindParam('codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    public function findOneByCodalf(string $codalf): ?object
    {
        $this->query->prepare('SELECT * FROM uimpadm.vprext_tipocurso WHERE codalf = :codalf');
        $this->query->bindParam(':codalf', $codalf);
        return $this->query->execute()->fetchObject() ?: null;
    }

    public function findOneByTipoCodalf(string $tipoCodalf): ?object
    {
        $this->query->prepare('SELECT * FROM uimpadm.vprext_tipocurso WHERE tipo_codalf = :tipo_codalf');
        $this->query->bindParam(':tipo_codalf', $tipoCodalf);
        return $this->query->execute()->fetchObject() ?: null;
    }

    public function insert(array $data): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.crear_tipo_curso(
            :p_codalf,
            :p_any_anyaca,
            :p_nomes,
            :p_nomen,
            :p_desces,
            :p_descen,
            :p_activo,
            :p_tipo_codalf,
            :p_codnum
        ); END;';

        $inputParams = [
            [':p_codalf', $data['codalf'], 50],
            [':p_nomes', $data['nomes'], 255],
            [':p_nomen', $data['nomen'], 255],
            [':p_desces', $data['desces'], 4000],
            [':p_descen', $data['descen'], 4000],
            [':p_activo', $data['activo'], 1],
            [':p_tipo_codalf', $data['tipo_codalf'], 50],
            [':p_any_anyaca', $data['any_anyaca'], 7],
        ];
        $outputParams = [
            [':p_codnum', 50],
        ];

        $this->query->callProcedure($sql, $inputParams, $outputParams);
    }

    public function update(string $codnum, array $data): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_tipo_curso(
            :p_codnum,
            :p_codalf,
            :p_nomes,
            :p_nomen,
            :p_desces,
            :p_descen,
            :p_activo,
            :p_tipo_codalf
        ); END;';

        $inputParams = [
            [':p_codnum', $codnum, 50],
            [':p_codalf', $data['codalf'], 50],
            [':p_nomes', $data['nomes'], 255],
            [':p_nomen', $data['nomen'], 255],
            [':p_desces', $data['desces'], 4000],
            [':p_descen', $data['descen'], 4000],
            [':p_activo', $data['activo'], 1],
            [':p_tipo_codalf', $data['tipo_codalf'], 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function delete(string $codnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_tipo_curso(:p_codnum); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function setActive(string $codnum, string $activo): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.activar_tipo_curso(:p_codnum, :p_activo); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
            [':p_activo', $activo, 1],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }
}
