<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextTasas extends OracleDatabase
{

    private const SELECT_BUDGET_COLUMNS = "
        t.codnum,
        t.concepto_presupuesto,
        t.descripcion,
        TO_CHAR(
            t.importe,
            'FM9999999990D00',
            'NLS_NUMERIC_CHARACTERS = ''.,'''
        ) importe
    ";

    private const SELECT_COLUMNS = "
        t.codnum,
        t.uxxi_id,
        t.curso_codigo,
        t.anyo_academico,
        t.descripcion,
        t.descripcion_ingles,
        TO_CHAR(
            t.importe,
            'FM9999999990D00',
            'NLS_NUMERIC_CHARACTERS = ''.,'''
        ) importe,
        t.origen,
        TO_CHAR(t.fecha_importacion, 'YYYY-MM-DD HH24:MI:SS') fecha_importacion,
        TO_CHAR(t.fecha_creacion, 'YYYY-MM-DD HH24:MI:SS') fecha_creacion,
        TO_CHAR(t.fecha_actualizacion, 'YYYY-MM-DD HH24:MI:SS') fecha_actualizacion,
        t.concepto_presupuesto,
        t.ambito_presupuesto
    ";

    public function findById(string $id): ?object
    {
        $this->query->prepare('SELECT ' . self::SELECT_COLUMNS . ' FROM uimpadm.vprext_tasas t WHERE t.codnum = :id');
        $this->query->bindParam(':id', $id);
        return $this->query->execute(true)->fetchObject();
    }

    public function findByUxxiId(string $uxxiId): ?object
    {
        $this->query->prepare('SELECT ' . self::SELECT_COLUMNS . 'FROM uimpadm.vprext_tasas t WHERE t.uxxi_id = :uxxi_id');
        $this->query->bindParam(':uxxi_id', $uxxiId);
        return $this->query->execute(true)->fetchObject();
    }

    public function findBudgetSelectableByAcademicYear(string $anyoAcademico): array
    {
        $this->query->prepare(
            'SELECT ' . self::SELECT_BUDGET_COLUMNS . '
            FROM uimpadm.vprext_tasas t
            WHERE t.concepto_presupuesto IS NOT NULL
              AND t.ambito_presupuesto IS NOT NULL
              AND t.anyo_academico = :anyo_academico
            ORDER BY t.concepto_presupuesto, t.descripcion, t.codnum'
        );
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        return $this->query->execute(true)->fetchObjectAll();
    }

    public function findAvailableForBudgetByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = [];
        foreach (array_values($ids) as $index => $id) {
            $placeholders[] = ':id_' . $index;
        }
        $this->query->prepare(
            'SELECT ' . self::SELECT_BUDGET_COLUMNS . '
            FROM uimpadm.vprext_tasas t
            WHERE t.concepto_presupuesto IS NOT NULL
              AND t.ambito_presupuesto IS NOT NULL
              AND t.codnum IN (' . implode(', ', $placeholders) . ')
            ORDER BY t.concepto_presupuesto, t.descripcion, t.codnum'
        );
        foreach (array_values($ids) as $index => $id) {
            $value = $id;
            $this->query->bindParam(':id_' . $index, $value);
        }

        return $this->query->execute(true)->fetchObjectAll();
    }

    public function insert(Tasa $tasa): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.crear_tasa(
            :p_uxxi_id,
            :p_curso_codigo,
            :p_anyo_academico,
            :p_descripcion,
            :p_descripcion_ingles,
            :p_importe,
            :p_origen,
            :p_fecha_importacion,
            :p_fecha_creacion,
            :p_fecha_actualizacion,
            :p_concepto_presupuesto,
            :p_ambito_presupuesto
        ); END;';

        $inputParams = [
            [':p_uxxi_id', $tasa->getUxxiId(), 255],
            [':p_curso_codigo', $tasa->getCursoCodigo(), 4],
            [':p_anyo_academico', $tasa->getAnyoAcademico(), 7],
            [':p_descripcion', $tasa->getDescripcion(), 75],
            [':p_descripcion_ingles', $tasa->getDescripcionIngles(), 75],
            [':p_importe', $tasa->getImporte(), 32],
            [':p_origen', $tasa->getOrigen(), 6],
            [':p_fecha_importacion', $this->formatDate($tasa->getFechaImportacion()), 19],
            [':p_fecha_creacion', $this->formatDate($tasa->getFechaCreacion()), 19],
            [':p_fecha_actualizacion', $this->formatDate($tasa->getFechaActualizacion()), 19],
            [':p_concepto_presupuesto', $tasa->getConceptoPresupuesto(), 20],
            [':p_ambito_presupuesto', $tasa->getAmbitoPresupuesto(), 12],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function update(Tasa $tasa): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_tasa(
            :p_codnum,
            :p_curso_codigo,
            :p_anyo_academico,
            :p_descripcion,
            :p_descripcion_ingles,
            :p_importe,
            :p_fecha_importacion,
            :p_fecha_actualizacion,
            :p_concepto_presupuesto,
            :p_ambito_presupuesto
        ); END;';

        $inputParams = [
            [':p_codnum', $tasa->getId(), 50],
            [':p_curso_codigo', $tasa->getCursoCodigo(), 4],
            [':p_anyo_academico', $tasa->getAnyoAcademico(), 7],
            [':p_descripcion', $tasa->getDescripcion(), 75],
            [':p_descripcion_ingles', $tasa->getDescripcionIngles(), 75],
            [':p_importe', $tasa->getImporte(), 32],
            [':p_fecha_importacion', $this->formatDate($tasa->getFechaImportacion()), 19],
            [':p_fecha_actualizacion', $this->formatDate($tasa->getFechaActualizacion()), 19],
            [':p_concepto_presupuesto', $tasa->getConceptoPresupuesto(), 20],
            [':p_ambito_presupuesto', $tasa->getAmbitoPresupuesto(), 12],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function delete(string $id): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_tasa(:p_codnum); END;';
        $this->query->callProcedure($sql, [[':p_codnum', $id, 50]]);
    }

    public function findByCriteria(TasaListCriteria $criteria): array
    {
        list($where, $params) = $this->buildWhere($criteria);
        $orderMap = [
            'id' => 't.codnum',
            'curso' => 't.curso_codigo',
            'anyo' => 't.anyo_academico',
            'descripcion' => 't.descripcion',
            'importe' => 't.importe',
            'origen' => 't.origen',
            'fecha_importacion' => 't.fecha_importacion',
        ];
        $sql = 'SELECT ' . self::SELECT_COLUMNS . '
                FROM uimpadm.vprext_tasas t'
            . $where
            . ' ORDER BY ' . $orderMap[$criteria->getSort()]
            . ' ' . $criteria->getDirection()
            . ', t.codnum DESC'
            . ' OFFSET ' . $criteria->getOffset() . ' ROWS'
            . ' FETCH NEXT ' . $criteria->getLimit() . ' ROWS ONLY';
        $this->query->prepare($sql);
        $this->query->bindParams($params);

        return $this->query->execute(true)->fetchObjectAll();
    }

    public function countByCriteria(TasaListCriteria $criteria): int
    {
        list($where, $params) = $this->buildWhere($criteria);
        $this->query->prepare('SELECT COUNT(*) total FROM uimpadm.vprext_tasas t' . $where);
        $this->query->bindParams($params);
        $row = $this->query->execute(true)->fetchObject();

        return $row ? (int) $row->total : 0;
    }

    public function findAllByCriteria(TasaListCriteria $criteria): array
    {
        list($where, $params) = $this->buildWhere($criteria);
        $this->query->prepare('SELECT ' . self::SELECT_COLUMNS . ' FROM uimpadm.vprext_tasas t' . $where . ' ORDER BY t.codnum DESC');
        $this->query->bindParams($params);
        return $this->query->execute(true)->fetchObjectAll();
    }

    private function formatDate(?\DateTimeInterface $date): ?string
    {
        return $date === null ? null : $date->format('Y-m-d');
    }

    private function buildWhere(TasaListCriteria $criteria): array
    {
        $conditions = [];
        $params = [];

        if ($criteria->getCursoCodigo() !== null) {
            $conditions[] = 't.curso_codigo = :curso_codigo';
            $params[':curso_codigo'] = $criteria->getCursoCodigo();
        }
        if ($criteria->getAnyoAcademico() !== null) {
            $conditions[] = 't.anyo_academico = :anyo_academico';
            $params[':anyo_academico'] = $criteria->getAnyoAcademico();
        }
        if ($criteria->getDescripcion() !== null) {
            $conditions[] = 'UPPER(t.descripcion) LIKE :descripcion';
            $params[':descripcion'] = '%' . strtoupper($criteria->getDescripcion()) . '%';
        }
        if ($criteria->getOrigen() !== null) {
            $conditions[] = 't.origen = :origen';
            $params[':origen'] = $criteria->getOrigen();
        }
        if ($criteria->getImporteMin() !== null) {
            $conditions[] = 't.importe >= TO_NUMBER(:importe_min) / 100';
            $params[':importe_min'] = $criteria->getImporteMinCents();
        }
        if ($criteria->getImporteMax() !== null) {
            $conditions[] = 't.importe <= TO_NUMBER(:importe_max) / 100';
            $params[':importe_max'] = $criteria->getImporteMaxCents();
        }

        return [
            $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '',
            $params,
        ];
    }
}
