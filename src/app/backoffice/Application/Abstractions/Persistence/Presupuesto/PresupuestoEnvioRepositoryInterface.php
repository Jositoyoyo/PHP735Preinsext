<?php

namespace Backoffice\Application\Abstractions\Persistence\Presupuesto;

interface PresupuestoEnvioRepositoryInterface
{
    public function findByKey(string $key): ?array;
    public function reserve(
        string $presupuestoId,
        string $key,
        string $recipient,
        ?string $note,
        string $userId,
        \DateTimeInterface $now
    ): string;
    public function finish(string $id, string $status, ?string $error, \DateTimeInterface $now): void;
    public function findByPresupuestoId(string $presupuestoId): array;
}
