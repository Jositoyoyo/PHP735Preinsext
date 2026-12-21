<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;

class PrextCursos extends OracleDatabase
{
    public function findByListCriteria(CursoListCriteria $criteria): array
    {
        $conditions = ['c.any_anyaca = :any_anyaca'];
        $params = [':any_anyaca' => $criteria->getAnyoAcademico()];
        foreach (['codigo' => ['codalf', $criteria->getCodigo()], 'nombre' => ['nomes', $criteria->getNombre()]] as $key => $filter) {
            list($column, $value) = $filter;
            if ($value !== null) {
                $conditions[] = "UPPER(c.$column) LIKE UPPER(:$key) ESCAPE '\\'";
                $params[':' . $key] = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value) . '%';
            }
        }
        foreach ([
            'tipo_curso' => ['tipocurso_codnum', $criteria->getTipoCurso()],
            'semanas' => ['num_semanas', $criteria->getSemanas()],
            'mes' => ['mes', $criteria->getMes()],
            'estado' => ['activo', $criteria->getEstado()],
        ] as $key => $filter) {
            list($column, $value) = $filter;
            if ($value !== null) {
                $conditions[] = "c.$column = :$key";
                $params[':' . $key] = $value;
            }
        }
        if ($criteria->getFechaInicio() !== null) {
            $conditions[] = "c.fecha_inicio >= TO_DATE(:fecha_inicio, 'YYYY-MM-DD')";
            $params[':fecha_inicio'] = $criteria->getFechaInicio();
        }
        if ($criteria->getFechaFin() !== null) {
            $conditions[] = "c.fecha_fin < TO_DATE(:fecha_fin, 'YYYY-MM-DD') + 1";
            $params[':fecha_fin'] = $criteria->getFechaFin();
        }
        $sql = "SELECT c.*, TO_CHAR(c.fecha_inicio, 'YYYY-MM-DD') AS fecha_inicio_iso, TO_CHAR(c.fecha_fin, 'YYYY-MM-DD') AS fecha_fin_iso FROM uimpadm.vprext_cursos c WHERE "
            . implode(' AND ', $conditions) . ' ORDER BY c.codalf ASC, c.codnum DESC';
        $this->query->prepare($sql);
        foreach ($params as $key => $value) {
            $this->query->bindParam($key, $value);
        }
        return $this->query->execute()->fetchObjectAll();
    }
    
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

    public function findActiveByAnyoAndTipo(string $anyAnyaca, string $tipoCodnum): array
    {
        $sql = "SELECT c.* FROM uimpadm.vprext_cursos c WHERE c.any_anyaca = :any_anyaca AND c.tipocurso_codnum = :tipo_codnum AND c.activo = 'S' ORDER BY c.codalf, c.fecha_inicio, c.codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':any_anyaca', $anyAnyaca);
        $this->query->bindParam(':tipo_codnum', $tipoCodnum);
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

    //revisar si es necesario este metodo, ya que no se usa en ningun lado
    public function existsAny(): bool
    {
        $sql = "SELECT c.codnum FROM uimpadm.vprext_cursos c WHERE ROWNUM <= 1";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObject() !== null;
    }

    //revisar si es necesario este metodo, ya que no se usa en ningun lado
    public function existsByImportKey(string $codalf, string $numSemanas, string $mes, string $anio, string $anyAnyaca, string $tipoCodnum): bool
    {
        $sql = "SELECT c.codnum FROM uimpadm.vprext_cursos c
                WHERE c.codalf = :codalf
                  AND c.num_semanas = :num_semanas
                  AND c.mes = :mes
                  AND c.anio = :anio
                  AND c.any_anyaca = :any_anyaca
                  AND c.tipocurso_codnum = :tipo_codnum";

        $this->query->prepare($sql);
        $this->query->bindParam(':codalf', $codalf);
        $this->query->bindParam(':num_semanas', $numSemanas);
        $this->query->bindParam(':mes', $mes);
        $this->query->bindParam(':anio', $anio);
        $this->query->bindParam(':any_anyaca', $anyAnyaca);
        $this->query->bindParam(':tipo_codnum', $tipoCodnum);

        return $this->query->execute()->fetchObject() !== null;
    }

    public function insert(array $data): void
    {
        
        $sql = 'BEGIN uimpadm.pkg_preinsext.crear_curso(
            :p_tipo_codnum,
            :p_codalf,
            :p_nomes,
            :p_nomen,
            :p_centro,
            :p_any_anyaca,
            :p_fecha_inicio,
            :p_fecha_fin,
            :p_numhor,
            :p_num_semanas,
            :p_mes,
            :p_anio,
            :p_codnum,
            :p_desc1,
            :p_desc3
        ); END;';

        $inputParams = [
            [':p_tipo_codnum', $data['tipocurso_codnum'], 50],
            [':p_codalf', $data['codalf'], 50],
            [':p_nomes', $data['nomes'], 255],
            [':p_nomen', $data['nomen'], 255],
            [':p_centro', $data['centro'], 255],
            [':p_any_anyaca', $data['any_anyaca'], 10],
            [':p_fecha_inicio', $this->dateToIso($data['fecha_inicio']), 10],
            [':p_fecha_fin', $this->dateToIso($data['fecha_fin']), 10],
            [':p_numhor', $data['numhor'], 50],
            [':p_num_semanas', $data['num_semanas'], 50],
            [':p_mes', $data['mes'], 50],
            [':p_anio', $data['anio'], 50],
            [':p_desc1', $data['desc1'], 4000],
            [':p_desc3', $data['desc3'], 4000],
        ];
        $this->query->callProcedure($sql, $inputParams, [[':p_codnum', 50]]);
    }

    public function update(string $codnum, array $data): void
    {
        
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_curso(
            :p_codnum,
            :p_tipo_codnum,
            :p_codalf,
            :p_nomes,
            :p_nomen,
            :p_centro,
            :p_any_anyaca,
            :p_fecha_inicio,
            :p_fecha_fin,
            :p_numhor,
            :p_num_semanas,
            :p_mes,
            :p_anio,
            :p_desc1,
            :p_desc3
        ); END;';

        $inputParams = [
            [':p_codnum', $codnum, 50],
            [':p_tipo_codnum', $data['tipocurso_codnum'], 50],
            [':p_codalf', $data['codalf'], 50],
            [':p_nomes', $data['nomes'], 255],
            [':p_nomen', $data['nomen'], 255],
            [':p_centro', $data['centro'], 255],
            [':p_any_anyaca', $data['any_anyaca'], 10],
            [':p_fecha_inicio', $this->dateToIso($data['fecha_inicio']), 10],
            [':p_fecha_fin', $this->dateToIso($data['fecha_fin']), 10],
            [':p_numhor', $data['numhor'], 50],
            [':p_num_semanas', $data['num_semanas'], 50],
            [':p_mes', $data['mes'], 50],
            [':p_anio', $data['anio'], 50],
            [':p_desc1', $data['desc1'], 4000],
            [':p_desc3', $data['desc3'], 4000],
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

    private function dateToIso(?string $value): string
    {
        foreach (['Y-m-d', 'd/m/y', 'd/m/Y'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!' . $format, (string) $value);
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
