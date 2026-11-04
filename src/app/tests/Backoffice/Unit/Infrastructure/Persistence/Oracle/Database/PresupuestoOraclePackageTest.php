<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use PHPUnit\Framework\TestCase;

class PresupuestoOraclePackageTest extends TestCase
{
    public function testPackageContainsRequiredProceduresWithoutInternalTransactionControl(): void
    {
        $path = __DIR__
            . '/../../../../../../../../support/database/Migrations/28-07-2026/presupuestos/package.sql';
        $sql = file_get_contents($path);

        self::assertNotFalse($sql);
        foreach (
            [
                'PROCEDURE crear_cabecera',
                'PROCEDURE actualizar_cabecera',
                'PROCEDURE eliminar_lineas',
                'PROCEDURE finalizar_envio',
                'ACTUALIZADO',
                'NO_EXISTE',
                'CONFLICTO',
            ] as $expected
        ) {
            self::assertStringContainsString($expected, $sql);
        }
        self::assertSame(0, preg_match('/\b(COMMIT|ROLLBACK)\b/i', $sql));
        self::assertStringNotContainsString('prext_presupuesto_avisos', $sql);
        self::assertStringNotContainsString('tasa_uxxi_id', $sql);
        self::assertStringNotContainsString('motivo_ajuste', $sql);
    }
}
