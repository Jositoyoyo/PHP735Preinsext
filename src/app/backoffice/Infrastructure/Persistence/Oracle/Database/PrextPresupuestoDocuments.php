<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextPresupuestoDocuments extends OracleDatabase
{

    public function findByBudget(string $budgetId): ?object
    {
        $sql = "SELECT d.* FROM uimpadm.prext_presupuesto_documentos d WHERE d.presupuesto_codnum = :budgetId";
        $this->query->prepare($sql)->bindParam(':budgetId', $budgetId);
        return $this->query->execute(true)->fetchObject();
    }

    public function insert(string $budgetId, string $version, PresupuestoPdf $document, \DateTimeInterface $now): void
    {

        $sql = "BEGIN uimpadm.pkg_preinsext.insertar_documento(
            :p_presupuesto_codnum,
            :p_version,
            :p_nombre,
            :p_ruta,
            :p_mime_type,
            :p_tamano,
            :p_sha256,
            TO_DATE(:p_fecha_creacion, 'YYYY-MM-DD')
        ); END;";

        $inputParams = 
        [
            [':p_presupuesto_codnum', $budgetId, 50],
            [':p_version', $version, 20],
            [':p_nombre', $document->getFilename(), 255],
            [':p_ruta', $document->getPath(), 1000],
            [':p_mime_type', $document->getMimeType(), 100],
            [':p_tamano', $document->getSize(), 50],
            [':p_sha256', $document->getSha256(), 64],
            [':p_fecha_creacion', $now->format('Y-m-d'), 19],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    public function delete(string $id): void
    {
        $sql = "BEGIN uimpadm.pkg_preinsext.eliminar_documento(:p_codnum); END;";
        $inputParams = [ [':p_codnum', $id, 50] ];
        $this->query->callProcedure($sql, $inputParams);
    }

}
