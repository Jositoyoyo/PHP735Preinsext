<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextTasasTest extends TestCase
{
    public function testListsClassifiedBudgetRatesForAcademicYearInStableOrder(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(
            self::callback(function (string $sql): bool {
                self::assertStringContainsString('t.concepto_presupuesto IS NOT NULL', $sql);
                self::assertStringContainsString('t.ambito_presupuesto IS NOT NULL', $sql);
                self::assertStringContainsString('t.anyo_academico = :anyo_academico', $sql);
                self::assertStringContainsString(
                    'ORDER BY t.concepto_presupuesto, t.descripcion, t.codnum',
                    $sql
                );
                return true;
            })
        )->willReturnSelf();
        $query->expects(self::once())->method('bindParam')
            ->with(':anyo_academico', '2026-27')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([(object) ['codnum' => 7]]);

        self::assertCount(1, $this->database($query)->findBudgetSelectableByAcademicYear('2026-27'));
    }

    public function testResolvesIdsWithGeneratedBoundParameters(): void
    {
        $query = $this->createMock(OracleQueryInterface::class);
        $query->expects(self::once())->method('prepare')->with(
            self::callback(function (string $sql): bool {
                self::assertStringContainsString('t.codnum IN (:id_0, :id_1)', $sql);
                self::assertStringContainsString('t.concepto_presupuesto IS NOT NULL', $sql);
                self::assertStringContainsString('t.ambito_presupuesto IS NOT NULL', $sql);
                self::assertStringNotContainsString('t.origen', $sql);
                return true;
            })
        )->willReturnSelf();
        $query->expects(self::exactly(2))->method('bindParam')->willReturnSelf();
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([]);

        self::assertSame(
            [],
            $this->database($query)->findAvailableForBudgetByIds([7, 8])
        );
    }

    private function database(OracleQueryInterface $query): PrextTasas
    {
        $connection = $this->createMock(OracleConnectionInterface::class);
        $connection->method('createQuery')->willReturn($query);
        $database = new PrextTasas();
        $database->setConnection($connection);
        return $database;
    }
}
