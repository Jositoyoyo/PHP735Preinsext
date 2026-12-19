<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Domain\Repository\Curso\CursoTipoInvalidoException;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextCursos extends OracleDatabase
{
    
    public function findAll(): array
    {
        $this->query->prepare("SELECT c.* FROM uimpadm.vprext_cursos c ORDER BY c.any_anyaca DESC, c.codalf ASC, c.codnum DESC");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findByAnyoAcademico(string $anyAnyaca): array
    {
        $sql = "SELECT c.* FROM uimpadm.vprext_cursos c WHERE c.any_anyaca = :any_anyaca ORDER BY c.codalf ASC, c.codnum DESC";
        $this->query->prepare($sql);
        $this->query->bindParam(':any_anyaca', $anyAnyaca);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findOneByCodalfAndAnyoAcademico(string $codalf, string $anyAnyaca): ?object
    {
        $sql = "SELECT * FROM (
                    SELECT c.* FROM uimpadm.vprext_cursos c
                    WHERE c.codalf = :codalf AND c.any_anyaca = :any_anyaca
                    ORDER BY c.codnum ASC
                ) WHERE ROWNUM <= 1";
        $this->query->prepare($sql);
        $this->query->bindParam(':codalf', $codalf);
        $this->query->bindParam(':any_anyaca', $anyAnyaca);
        return $this->query->execute()->fetchObject();
    }

    public function findLatest(string $limit): array
    {
        $sql = "SELECT * FROM (
                    SELECT c.* FROM uimpadm.vprext_cursos c
                    ORDER BY c.any_anyaca DESC, c.codalf ASC, c.codnum DESC
                ) WHERE ROWNUM <= :limit";

        $this->query->prepare($sql);
        $this->query->bindParam(':limit', $limit);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findByCodnum(string $codnum): ?object
    {
        $this->query->prepare("SELECT * FROM uimpadm.vprext_cursos c WHERE c.codnum = :codnum");
        $this->query->bindParam(':codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    public function existsAny(): bool
    {
        $sql = "SELECT c.codnum FROM uimpadm.vprext_cursos c WHERE ROWNUM <= 1";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObject() !== null;
    }

    public function existsByImportKey(string $codalf, string $numSemanas, string $mes, string $anio, string $anyAnyaca, string $tipoCodalf): bool
    {
        $sql = "SELECT c.codnum FROM uimpadm.vprext_cursos c
                WHERE c.codalf = :codalf
                  AND c.num_semanas = :num_semanas
                  AND c.mes = :mes
                  AND c.anio = :anio
                  AND c.any_anyaca = :any_anyaca
                  AND c.tipo_codalf = :tipo_codalf";

        $this->query->prepare($sql);
        $this->query->bindParam(':codalf', $codalf);
        $this->query->bindParam(':num_semanas', $numSemanas);
        $this->query->bindParam(':mes', $mes);
        $this->query->bindParam(':anio', $anio);
        $this->query->bindParam(':any_anyaca', $anyAnyaca);
        $this->query->bindParam(':tipo_codalf', $tipoCodalf);

        return $this->query->execute()->fetchObject() !== null;
    }

    public function insert(array $data): void
    {
        $tipoCodnum = $this->resolveTipoCodnum($data);
        $sql = 'BEGIN uimpadm.pkg_preinsext.crear_curso(
            :p_ticurso_cod,
            :p_codalf,
            :p_nomes,
            :p_nomen,
            :p_centro,
            :p_any_anyaca,
            :p_tipo_codalf,
            :p_fecha_inicio,
            :p_fecha_fin,
            :p_numhor,
            :p_num_semanas,
            :p_mes,
            :p_anio,
            :p_codnum
        ); END;';

        $inputParams = [
            [':p_codalf', $data['codalf'], 50],
            [':p_ticurso_cod', $tipoCodnum, 50],
            [':p_nomes', $data['nomes'], 255],
            [':p_nomen', $data['nomen'], 255],
            [':p_centro', $data['centro'], 255],
            [':p_any_anyaca', $data['any_anyaca'], 10],
            [':p_tipo_codalf', $data['tipo_codalf'], 50],
            [':p_fecha_inicio', self::procedureDate($data['fecha_inicio']), 10],
            [':p_fecha_fin', self::procedureDate($data['fecha_fin']), 10],
            [':p_numhor', $data['numhor'], 50],
            [':p_num_semanas', $data['num_semanas'], 50],
            [':p_mes', $data['mes'], 50],
            [':p_anio', $data['anio'], 50],
        ];
        $this->query->callProcedure($sql, $inputParams, [[':p_codnum', 50]]);
    }

    private function resolveTipoCodnum(array $data): string
    {
        $this->query->prepare('SELECT codnum FROM uimpadm.vprext_tipocurso WHERE any_anyaca = :any_anyaca AND tipo_codalf = :tipo_codalf');
        $this->query->bindParam(':any_anyaca', $data['any_anyaca']);
        $this->query->bindParam(':tipo_codalf', $data['tipo_codalf']);
        $tipos = $this->query->execute(true)->fetchObjectAll();
        if (count($tipos) !== 1) {
            throw new CursoTipoInvalidoException('The course type is missing or ambiguous for the academic year.');
        }
        $tipoCodnum = (string) ($tipos[0]->CODNUM ?? $tipos[0]->codnum ?? '');
        if ($tipoCodnum === '' || !ctype_digit($tipoCodnum)) {
            throw new CursoTipoInvalidoException('The course type identifier is invalid.');
        }
        return $tipoCodnum;
    }

    public function update(string $codnum, array $data): void
    {
        $tipoCodnum = $this->resolveTipoCodnum($data);
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_curso(
            :p_codnum,
            :p_ticurso_cod,
            :p_codalf,
            :p_nomes,
            :p_nomen,
            :p_centro,
            :p_any_anyaca,
            :p_tipo_codalf,
            :p_fecha_inicio,
            :p_fecha_fin,
            :p_numhor,
            :p_num_semanas,
            :p_mes,
            :p_anio
        ); END;';

        $inputParams = [
            [':p_codnum', $codnum, 50],
            [':p_ticurso_cod', $tipoCodnum, 50],
            [':p_codalf', $data['codalf'], 50],
            [':p_nomes', $data['nomes'], 255],
            [':p_nomen', $data['nomen'], 255],
            [':p_centro', $data['centro'], 255],
            [':p_any_anyaca', $data['any_anyaca'], 10],
            [':p_tipo_codalf', $data['tipo_codalf'], 50],
            [':p_fecha_inicio', self::procedureDate($data['fecha_inicio']), 10],
            [':p_fecha_fin', self::procedureDate($data['fecha_fin']), 10],
            [':p_numhor', $data['numhor'], 50],
            [':p_num_semanas', $data['num_semanas'], 50],
            [':p_mes', $data['mes'], 50],
            [':p_anio', $data['anio'], 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function delete(string $codnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_curso(:p_codnum); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    private static function procedureDate(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }
        foreach (['Y-m-d', 'd/m/y', 'd/m/Y'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!' . $format, $value);
            if ($date !== false && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }
        throw new \InvalidArgumentException('Invalid course date.');
    }

    public function activate(string $codnum, string $activo): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.activar_curso(:p_codnum, :p_activo); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
            [':p_activo', $activo, 1],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

}
