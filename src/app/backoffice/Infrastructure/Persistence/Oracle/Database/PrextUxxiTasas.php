<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextUxxiTasas extends OracleDatabase
{
    public function findByAcademicYearAndCourse(
        string $anyoAcademico,
        string $cursoCodigo
    ): array {
        $this->query->prepare(
            'SELECT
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
            WHERE tas.any_anyaca = :anyo_academico
                AND tas.pla_codalf = :curso_codigo
            ORDER BY tas.codnum, tas.desid1, tas.desid3, tas.impeco'
        );
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        $this->query->bindParam(':curso_codigo', $cursoCodigo);

        return $this->query->execute(true)->fetchObjectAll();
    }
}
