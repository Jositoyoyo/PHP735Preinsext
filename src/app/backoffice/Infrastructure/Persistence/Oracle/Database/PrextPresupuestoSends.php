<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextPresupuestoSends extends OracleDatabase
{
    public function findByKey(string $key): ?object
    {
        $sql = "SELECT e.codnum,e.presupuesto_codnum,e.idempotency_key,
            e.destinatario,e.nota,e.estado,e.mensaje_error,e.usuario_codnum,
            TO_CHAR(e.fecha_solicitud,'YYYY-MM-DD HH24:MI:SS') fecha_solicitud,
            TO_CHAR(e.fecha_resultado,'YYYY-MM-DD HH24:MI:SS') fecha_resultado
            FROM uimpadm.prext_presupuesto_envios e
            WHERE e.idempotency_key=:key";
        $this->query->prepare($sql)->bindParam(':key', $key);
        return $this->query->execute(true)->fetchObject();
    }

    public function reserve(
        string $budgetId,
        string $key,
        string $recipient,
        ?string $note,
        string $userId,
        \DateTimeInterface $now
    ): string {
        $sql = 'SELECT uimpadm.prext_pres_envios_seq.NEXTVAL value FROM dual';
        $this->query->prepare($sql);
        $row = $this->query->execute(true)->fetchObject();
        $id = trim((string) $row->value);
        $sql = "INSERT INTO uimpadm.prext_presupuesto_envios
            (codnum,presupuesto_codnum,idempotency_key,destinatario,nota,estado,usuario_codnum,fecha_solicitud)
            VALUES (:id,:budget,:key,:recipient,:note,'PENDIENTE',:user_id,
                TO_DATE(:requested,'YYYY-MM-DD HH24:MI:SS'))";
        $this->query->prepare($sql)->bindParams([
            ':id' => $id, ':budget' => $budgetId, ':key' => $key, ':recipient' => $recipient,
            ':note' => $note, ':user_id' => $userId, ':requested' => $now->format('Y-m-d'),
        ])->execute(true);
        return $id;
    }

    public function finish(string $id, string $status, ?string $error, \DateTimeInterface $now): void
    {
        $sql = "BEGIN uimpadm.pkg_preinsext.finalizar_envio(
            :p_codnum,
            :p_estado,:p_mensaje_error,:p_fecha_resultado,:p_resultado
        ); END;";
        $result = $this->query->callProcedure($sql, [
            [':p_codnum', $id, 50],
            [':p_estado', $status, 12],
            [':p_mensaje_error', $error, 500],
            [':p_fecha_resultado', $now->format('Y-m-d'), 10],
        ], [[':p_resultado', 20]]);
        if (trim((string) ($result[':p_resultado'] ?? '')) !== 'ACTUALIZADO') {
            throw new \RuntimeException('Presupuesto send attempt was not found.');
        }
    }

    public function findByBudget(string $budgetId): array
    {
        $sql = "SELECT e.codnum,e.presupuesto_codnum,e.idempotency_key,
            e.destinatario,e.nota,e.estado,e.mensaje_error,e.usuario_codnum,
            TO_CHAR(e.fecha_solicitud,'YYYY-MM-DD HH24:MI:SS') fecha_solicitud,
            TO_CHAR(e.fecha_resultado,'YYYY-MM-DD HH24:MI:SS') fecha_resultado
            FROM uimpadm.prext_presupuesto_envios e
            WHERE e.presupuesto_codnum=:budget
            ORDER BY e.fecha_solicitud DESC";
        $this->query->prepare($sql)->bindParam(':budget', $budgetId);
        return $this->query->execute(true)->fetchObjectAll();
    }
}
