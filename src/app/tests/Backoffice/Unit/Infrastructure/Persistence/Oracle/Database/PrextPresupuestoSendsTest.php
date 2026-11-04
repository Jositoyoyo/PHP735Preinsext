<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoSends;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextPresupuestoSendsTest extends TestCase
{
    public function testFinishUsesStoredProcedure(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())
            ->method('callProcedure')
            ->with(
                self::callback(function (string $sql): bool {
                    self::assertStringContainsString(
                        'pkg_preinsext.finalizar_envio',
                        $sql
                    );
                    self::assertStringNotContainsString('TO_NUMBER', $sql);
                    self::assertStringNotContainsString('UPDATE ', strtoupper($sql));
                    return true;
                }),
                [
                    [':p_codnum', 1, 50],
                    [':p_estado', 'ENVIADO', 12],
                    [':p_mensaje_error', null, 500],
                    [':p_fecha_resultado', '2026-07-28', 10],
                ],
                [[':p_resultado', 20]]
            )
            ->willReturn([':p_resultado' => 'ACTUALIZADO']);
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextPresupuestoSends();
        $database->setConnection($connection);

        $database->finish(
            1,
            'ENVIADO',
            null,
            new \DateTimeImmutable('2026-07-28 10:00:00')
        );
    }
}
