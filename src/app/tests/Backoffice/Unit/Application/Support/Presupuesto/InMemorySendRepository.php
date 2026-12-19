<?php

namespace Tests\Backoffice\Unit\Application\Support\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoEnvioRepositoryInterface;

class InMemorySendRepository implements PresupuestoEnvioRepositoryInterface
{
    /** @var array */
    private $attempts = [];

    public function findByKey(string $key): ?array
    {
        return $this->attempts[$key] ?? null;
    }

    public function reserve(
        string $presupuestoId,
        string $key,
        string $recipient,
        ?string $note,
        string $userId,
        \DateTimeInterface $now
    ): string {
        $id = (string) (count($this->attempts) + 1);
        $this->attempts[$key] = [
            'id' => $id,
            'key' => $key,
            'estado' => 'PENDIENTE',
        ];
        return $id;
    }

    public function finish(string $id, string $status, ?string $error, \DateTimeInterface $now): void
    {
        foreach ($this->attempts as &$attempt) {
            if ($attempt['id'] === $id) {
                $attempt['estado'] = $status;
            }
        }
    }

    public function findByPresupuestoId(string $presupuestoId): array
    {
        return array_values($this->attempts);
    }
}
