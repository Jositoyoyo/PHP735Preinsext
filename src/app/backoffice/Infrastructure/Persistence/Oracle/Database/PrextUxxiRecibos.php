<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextUxxiRecibos extends OracleDatabase
{
    public function findByAcademicYearCourseAndDni(string $anyoAcademico, string $plaCodalf, string $dniAlumno): array 
    {
        $this->query->prepare(
            'SELECT
                rec.pla_codalf,
                rec.any_anyaca,
                rec.dnialu,
                rec.refreb,
                rec.impreb,
                rec.datemi,
                rec.datven,
                rec.flginv,
                rec.flgcobeur,
                rec.impcob,
                rec.datcob,
                rec.impdev,
                rec.datdev,
                rec.impdevalu,
                rec.tipdcmide,
                rec.letranif,
                rec.ll1alu,
                rec.ll2alu,
                rec.nomalu,
                rec.exp_numord,
                rec.afionline,
                rec.okviapago,
                rec.autorizacion4b,
                rec.operacion4b,
                rec.tipcob,
                rec.tippag,
                rec.remsap,
                rec.flgastblq,
                rec.numauto,
                rec.numasiento,
                rec.observaciones,
                rec.numexp,
                rec.erroronline,
                rec.desid1
            FROM
                uimpadm.vprext_uxxi_recibos rec
            WHERE
                rec.pla_codalf = :pla_codalf
                AND rec.any_anyaca = :anyo_academico
                AND rec.dnialu = :dnialu
            ORDER BY rec.datemi DESC, rec.refreb DESC'
        );
        $this->query->bindParam(':pla_codalf', $plaCodalf);
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        $this->query->bindParam(':dnialu', $dniAlumno);

        return $this->query->execute(true)->fetchObjectAll();
    }

    public function existsByAcademicYearCourseAndDni(string $anyoAcademico, string $plaCodalf, string $dniAlumno): bool
    {
        $this->query->prepare(
            'SELECT rec.refreb
            FROM uimpadm.vprext_uxxi_recibos rec
            WHERE rec.pla_codalf = :pla_codalf
                AND rec.any_anyaca = :anyo_academico
                AND rec.dnialu = :dnialu
                AND ROWNUM <= 1'
        );
        $this->query->bindParam(':pla_codalf', $plaCodalf);
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        $this->query->bindParam(':dnialu', $dniAlumno);

        return $this->query->execute(true)->fetchObject() !== null;
    }

    public function findByAcademicYeaAndDni(string $anyoAcademico, string $dniAlumno): array 
    {
        $this->query->prepare(
            'SELECT
                rec.pla_codalf,
                rec.any_anyaca,
                rec.dnialu,
                rec.refreb,
                rec.impreb,
                rec.datemi,
                rec.datven,
                rec.flginv,
                rec.flgcobeur,
                rec.impcob,
                rec.datcob,
                rec.impdev,
                rec.datdev,
                rec.impdevalu,
                rec.tipdcmide,
                rec.letranif,
                rec.ll1alu,
                rec.ll2alu,
                rec.nomalu,
                rec.exp_numord,
                rec.afionline,
                rec.okviapago,
                rec.autorizacion4b,
                rec.operacion4b,
                rec.tipcob,
                rec.tippag,
                rec.remsap,
                rec.flgastblq,
                rec.numauto,
                rec.numasiento,
                rec.observaciones,
                rec.numexp,
                rec.erroronline,
                rec.desid1
            FROM
                uimpadm.vprext_uxxi_recibos rec
            WHERE
                rec.any_anyaca = :anyo_academico
                AND rec.dnialu = :dnialu
            ORDER BY rec.datemi DESC, rec.refreb DESC'
        );
        $this->query->bindParam(':anyo_academico', $anyoAcademico);
        $this->query->bindParam(':dnialu', $dniAlumno);
        return $this->query->execute(true)->fetchObjectAll();
    }
}
