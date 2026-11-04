<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Domain\Exception\ConcurrentPresupuestoModificationException;
use Backoffice\Domain\Exception\PresupuestoNotFoundException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestos;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;
use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

class PrextPresupuestosTest extends TestCase
{
    public function testInsertHeaderBindsParametersWithoutSqlConversions(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects($this->once())
            ->method('callProcedure')
            ->with(
                $this->callback(function (string $sql): bool {
                    $this->assertStringContainsString(
                        'uimpadm.pkg_preinsext.crear_cabecera',
                        $sql
                    );
                    $this->assertStringContainsString(
                        ':p_solicitud_codnum',
                        $sql
                    );
                    $this->assertStringContainsString(
                        ':p_subtotal',
                        $sql
                    );
                    $this->assertStringContainsString(
                        ':p_usuario',
                        $sql
                    );
                    $this->assertStringNotContainsString('TO_NUMBER', $sql);
                    $this->assertStringNotContainsString(
                        'NLS_NUMERIC_CHARACTERS',
                        $sql
                    );
                    return true;
                }),
                $this->callback(function (array $params): bool {
                    $this->assertContains(
                        [':p_fecha_inicio_curso', '2022-07-04', 10],
                        $params
                    );
                    $this->assertContains(
                        [':p_fecha_fin_curso', '2022-07-18', 10],
                        $params
                    );
                    $this->assertContains(
                        [':p_fecha_entrada_aloj', '2022-07-03', 10],
                        $params
                    );
                    $this->assertContains(
                        [':p_fecha_salida_aloj', '2022-07-19', 10],
                        $params
                    );
                    $this->assertContains(
                        [':p_solicitud_codnum', '15', 50],
                        $params
                    );
                    $this->assertContains(
                        [':p_subtotal', '0.00', 32],
                        $params
                    );
                    return true;
                }),
                [[':p_codnum', 50]]
            )
            ->willReturn([':p_codnum' => '42']);

        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);

        $database = new PrextPresupuestos();
        $database->setConnection($connection);

        $budget = Presupuesto::createDraft(
            '15',
            '2026-27',
            'Nombre de prueba',
            'test@example.com',
            'es',
            null,
            null,
            null,
            new \DateTimeImmutable('2022-07-04'),
            new \DateTimeImmutable('2022-07-18'),
            null,
            new \DateTimeImmutable('2022-07-03'),
            new \DateTimeImmutable('2022-07-19'),
            null,
            [],
            '7',
            new \DateTimeImmutable('2026-07-24 12:00:00')
        );

        $this->assertSame('42', $database->insertHeader($budget));
    }

    public function testUpdateHeaderUsesExpectedVersionAndStoredProcedure(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())
            ->method('callProcedure')
            ->with(
                self::callback(function (string $sql): bool {
                    self::assertStringContainsString(
                        'uimpadm.pkg_preinsext.actualizar_cabecera',
                        $sql
                    );
                    self::assertStringContainsString(':p_row_version_esperada', $sql);
                    self::assertStringContainsString(':p_resultado', $sql);
                    return true;
                }),
                self::callback(function (array $params): bool {
                    self::assertContains(
                        [':p_row_version_esperada', '1', 50],
                        $params
                    );
                    self::assertContains(
                        [':p_row_version_nueva', '2', 50],
                        $params
                    );
                    return true;
                }),
                [[':p_resultado', 20]]
            )
            ->willReturn([':p_resultado' => 'ACTUALIZADO']);
        $database = $this->databaseWithQuery($query);
        $budget = PresupuestoTestFactory::draft();
        $budget->replaceDraft([], '1', '2', new \DateTimeImmutable());

        $database->updateHeader($budget);
    }

    public function testUpdateHeaderDistinguishesNotFoundFromConflict(): void
    {
        $notFoundQuery = $this->createMock(OracleQueryInterface::class);
        $notFoundQuery->method('callProcedure')
            ->willReturn([':p_resultado' => 'NO_EXISTE']);
        $budget = PresupuestoTestFactory::draft();
        $budget->replaceDraft([], '1', '2', new \DateTimeImmutable());

        try {
            $this->databaseWithQuery($notFoundQuery)->updateHeader($budget);
            self::fail('Expected not-found exception.');
        } catch (PresupuestoNotFoundException $exception) {
            self::assertInstanceOf(PresupuestoNotFoundException::class, $exception);
        }

        $conflictQuery = $this->createMock(OracleQueryInterface::class);
        $conflictQuery->method('callProcedure')
            ->willReturn([':p_resultado' => 'CONFLICTO']);
        $this->expectException(ConcurrentPresupuestoModificationException::class);
        $this->databaseWithQuery($conflictQuery)->updateHeader($budget);
    }

    public function testReplaceLinesUsesStoredProcedureInsteadOfDirectDelete(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())
            ->method('callProcedure')
            ->with(
                self::callback(function (string $sql): bool {
                    self::assertStringContainsString(
                        'uimpadm.pkg_preinsext.eliminar_lineas',
                        $sql
                    );
                    self::assertStringNotContainsString('TO_NUMBER', $sql);
                    self::assertSame(0, preg_match('/\bDELETE\b/i', $sql));
                    return true;
                }),
                [[':p_presupuesto_codnum', 1, 50]]
            );

        $this->databaseWithQuery($query)->replaceLines(
            PresupuestoTestFactory::draft()
        );
    }

    public function testHistoryExposesBudgetIdExpectedByTheView(): void
    {
        $expectedRows = [(object) ['id' => '42', 'numero' => 'PRE-2026-000042']];
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())
            ->method('prepare')
            ->with(self::callback(function (string $sql): bool {
                self::assertStringContainsString('p.codnum AS id', $sql);
                return true;
            }))
            ->willReturnSelf();
        $query->expects(self::once())
            ->method('bindParam')
            ->with(':request_id', '15')
            ->willReturnSelf();
        $query->expects(self::once())
            ->method('execute')
            ->with(true)
            ->willReturnSelf();
        $query->expects(self::once())
            ->method('fetchObjectAll')
            ->willReturn($expectedRows);

        self::assertSame(
            $expectedRows,
            $this->databaseWithQuery($query)->findHistory('15')
        );
    }

    public function testInsertLinesUsesPackageWithEveryLineParameter(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())
            ->method('callProcedure')
            ->with(
                self::callback(function (string $sql): bool {
                    self::assertStringContainsString(
                        'uimpadm.pkg_preinsext.insertar_linea',
                        $sql
                    );
                    self::assertStringNotContainsString('TO_NUMBER', $sql);
                    return true;
                }),
                [
                    [':p_presupuesto_codnum', 1, 50],
                    [':p_tasa', '20', 50],
                    [':p_orden', '1', 20],
                    [':p_descripcion', 'Official', 200],
                    [':p_cantidad', '1', 20],
                    [':p_precio', '10.00', 32],
                    [':p_importe', '10.00', 32],
                    [':p_concepto', 'MATRICULA', 20],
                ]
            );

        $this->databaseWithQuery($query)->insertLines(
            PresupuestoTestFactory::draft([
                PresupuestoLinea::create(
                    '1', '20', 'Official', '1', '10.00', 'MATRICULA'
                ),
            ])
        );
    }

    private function databaseWithQuery(OracleQueryInterface $query): PrextPresupuestos
    {
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextPresupuestos();
        $database->setConnection($connection);
        return $database;
    }
}
