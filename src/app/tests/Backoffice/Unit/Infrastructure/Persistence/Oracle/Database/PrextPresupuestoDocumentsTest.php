<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoDocuments;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextPresupuestoDocumentsTest extends TestCase
{
    public function testSqlFragmentDeclaresAndImplementsPackageProcedure(): void
    {
        $path = __DIR__
            . '/../../../../../../../../support/database/Migrations/29-07-2026/'
            . 'presupuestos/insertar-documento.sql';
        $sql = file_get_contents($path);

        self::assertNotFalse($sql);
        self::assertSame(
            2,
            substr_count($sql, 'PROCEDURE insertar_documento')
        );
        self::assertStringContainsString(
            'INSERT INTO uimpadm.prext_presupuesto_documentos',
            $sql
        );
        self::assertStringContainsString(
            'uimpadm.prext_pres_docs_seq.NEXTVAL',
            $sql
        );
        self::assertSame(0, preg_match('/\b(COMMIT|ROLLBACK)\b/i', $sql));
    }

    public function testInsertUsesPackageWithEveryDocumentParameter(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())
            ->method('callProcedure')
            ->with(
                self::callback(function (string $sql): bool {
                    self::assertStringContainsString(
                        'uimpadm.pkg_preinsext.insertar_documento',
                        $sql
                    );
                    self::assertStringNotContainsString('INSERT INTO', $sql);
                    self::assertStringContainsString(
                        "TO_DATE(:p_fecha_creacion, 'YYYY-MM-DD')",
                        $sql
                    );
                    return true;
                }),
                [
                    [':p_presupuesto_codnum', 12, 50],
                    [':p_version', '2', 20],
                    [':p_nombre', 'presupuesto.pdf', 255],
                    [':p_ruta', '/private/presupuesto.pdf', 1000],
                    [':p_mime_type', 'application/pdf', 100],
                    [':p_tamano', 1024, 50],
                    [':p_sha256', str_repeat('a', 64), 64],
                    [':p_fecha_creacion', '2026-07-29', 19],
                ]
            );

        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextPresupuestoDocuments();
        $database->setConnection($connection);

        $database->insert(
            12,
            '2',
            PresupuestoPdf::create(
                'presupuesto.pdf',
                '/private/presupuesto.pdf',
                'application/pdf',
                1024,
                str_repeat('a', 64)
            ),
            new \DateTimeImmutable('2026-07-29 10:30:00')
        );
    }
}
