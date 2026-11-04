<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoEnvioRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoSends;

class OraclePresupuestoEnvioRepository implements PresupuestoEnvioRepositoryInterface
{
    /** @var PrextPresupuestoSends */
    private $table;

    public function __construct(PrextPresupuestoSends $table)
    {
        $this->table = $table;
    }

    public function findByKey(string $key): ?array
    {
        return $this->map($this->table->findByKey($key));
    }
    public function reserve(
        string $presupuestoId,
        string $key,
        string $recipient,
        ?string $note,
        string $userId,
        \DateTimeInterface $now
    ): string
    {
        return $this->table->reserve($presupuestoId, $key, $recipient, $note, $userId, $now);
    }
    public function finish(string $id, string $status, ?string $error, \DateTimeInterface $now): void
    {
        $this->table->finish($id, $status, $error, $now);
    }
    public function findByPresupuestoId(string $presupuestoId): array
    {
        return array_map([$this, 'map'], $this->table->findByBudget($presupuestoId));
    }
    public function map(?object $row): ?array
    {
        return $row === null ? null : [
            'id' => trim((string) $row->codnum), 'presupuestoId' => trim((string) $row->presupuesto_codnum),
            'key' => trim($row->idempotency_key), 'destinatario' => trim($row->destinatario),
            'nota' => $row->nota === null ? null : trim($row->nota), 'estado' => trim($row->estado),
            'error' => $row->mensaje_error === null ? null : trim($row->mensaje_error),
            'usuarioId' => trim((string) $row->usuario_codnum),
            'fechaSolicitud' => trim($row->fecha_solicitud),
            'fechaResultado' => $row->fecha_resultado === null ? null : trim($row->fecha_resultado),
        ];
    }
}
