<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;
use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Base\Shared\Contract\Persistence\Oracle\OracleConnectionInterface;
use Base\Shared\Contract\Persistence\Oracle\OracleQueryInterface;
use PHPUnit\Framework\TestCase;

class PrextTasasTest extends TestCase
{
    public function testUnpagedListFiltersByYearAndBoundedAmount(): void
    {
        $sql = '';
        $params = [];
        $query = $this->createMock(OracleQueryInterface::class);
        $query->method('prepare')->willReturnCallback(static function ($value) use (&$sql, $query) { $sql = $value; return $query; });
        $query->method('bindParams')->willReturnCallback(static function ($value) use (&$params, $query) { $params = $value; return $query; });
        $query->method('execute')->willReturnSelf();
        $query->method('fetchObjectAll')->willReturn([]);
        $criteria = TasaListCriteria::fromArray(['origen' => 'MANUAL', 'importe_min' => '0', 'importe_max' => '25,50'], '2026-27');
        self::assertSame([], $this->database($query)->findAllByCriteria($criteria));
        self::assertSame('2026-27', $params[':anyo_academico']);
        self::assertSame('0', $params[':importe_min']);
        self::assertSame('2550', $params[':importe_max']);
        self::assertSame('MANUAL', $params[':origen']);
        self::assertStringContainsString('t.importe >= TO_NUMBER(:importe_min) / 100', $sql);
        self::assertStringContainsString('t.importe <= TO_NUMBER(:importe_max) / 100', $sql);
        self::assertStringNotContainsString('FETCH NEXT', $sql);
    }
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
