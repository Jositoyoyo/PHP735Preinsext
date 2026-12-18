<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextUxxiTasas extends OracleDatabase
{
    public function findPage(string $year, string $course, int $page, int $limit, string $sort, string $direction): array
    {
        if ($page < 1 || $page > 1000000 || !in_array($limit, [100, 200, 500], true) || !in_array($sort, ['curso', 'importe'], true) || !in_array($direction, ['ASC', 'DESC'], true)) {
            throw new \InvalidArgumentException('Invalid fee pagination.');
        }
        $where = 'tas.any_anyaca = :anyo_academico' . ($course !== '' ? ' AND tas.pla_codalf = :curso_codigo' : '');
        $groups = 'SELECT TRIM(tas.codnum) AS codnum, TRIM(tas.pla_codalf) AS pla_codalf, TRIM(tas.any_anyaca) AS any_anyaca, MIN(tas.impeco) AS amount FROM uimpadm.vprext_uxxi_tasas tas WHERE ' . $where . ' GROUP BY TRIM(tas.codnum), TRIM(tas.pla_codalf), TRIM(tas.any_anyaca)';
        $this->query->prepare('SELECT COUNT(*) AS total FROM (' . $groups . ')');
        $this->query->bindParam(':anyo_academico', $year);
        if ($course !== '') { $this->query->bindParam(':curso_codigo', $course); }
        $count = $this->query->execute(true)->fetchObject();
        $total = $count !== null ? (int) (\Base\Shared\Infrastructure\Persistence\Mapper\BaseMapper::value($count, 'total') ?? 0) : 0;
        $order = ($sort === 'importe' ? 'amount' : 'pla_codalf') . ' ' . $direction . ' NULLS LAST, pla_codalf ASC NULLS LAST, codnum ASC NULLS LAST, any_anyaca ASC';
        $sql = 'WITH groups_list AS (' . $groups . '), numbered AS (SELECT g.*, ROW_NUMBER() OVER (ORDER BY ' . $order . ') AS rn FROM groups_list g) SELECT tas.codnum, tas.pla_codalf, tas.desid1, tas.desid3, tas.impeco, tas.ace_codnum, tas.cim_tipcim, tas.cim_codnum, tas.any_anyaca FROM numbered n JOIN uimpadm.vprext_uxxi_tasas tas ON DECODE(TRIM(tas.codnum), n.codnum, 1, 0) = 1 AND DECODE(TRIM(tas.pla_codalf), n.pla_codalf, 1, 0) = 1 AND DECODE(TRIM(tas.any_anyaca), n.any_anyaca, 1, 0) = 1 WHERE n.rn > :offset_rows AND n.rn <= :end_rows ORDER BY n.rn, tas.desid1, tas.desid3, tas.impeco';
        $this->query->prepare($sql);
        $this->query->bindParam(':anyo_academico', $year);
        if ($course !== '') { $this->query->bindParam(':curso_codigo', $course); }
        $offset = (string) (($page - 1) * $limit);
        $end = (string) ($page * $limit);
        $this->query->bindParam(':offset_rows', $offset);
        $this->query->bindParam(':end_rows', $end);
        return ['rows' => $this->query->execute(true)->fetchObjectAll(), 'total' => $total];
    }
    public function findByAcademicYearAndCourse(
        string $anyoAcademico,
        string $cursoCodigo
    ): array {
        $sql = 'SELECT
                tas.codnum,
                tas.pla_codalf,
                tas.desid1,
                tas.desid3,
                tas.impeco,
                tas.ace_codnum,
                tas.cim_tipcim,
                tas.cim_codnum,
                tas.any_anyaca
            FROM uimpadm.vprext_uxxi_tasas tas
            WHERE tas.any_anyaca = :anyo_academico';
        if ($cursoCodigo !== '') {
            $sql .= ' AND tas.pla_codalf = :curso_codigo';
        }
        $sql .= ' ORDER BY tas.codnum, tas.desid1, tas.desid3, tas.impeco';
        $this->query->prepare($sql);
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        if ($cursoCodigo !== '') {
            $this->query->bindParam(':curso_codigo', $cursoCodigo);
        }

        return $this->query->execute(true)->fetchObjectAll();
    }
}
